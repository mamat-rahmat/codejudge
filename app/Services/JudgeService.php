<?php

namespace App\Services;

use App\Enums\SubmissionStatus;
use App\Models\Language;
use App\Models\Submission;
use App\Models\TestCase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class JudgeService
{
    private string $workDir;

    public function __construct()
    {
        $this->workDir = storage_path('app/judge');
        File::ensureDirectoryExists($this->workDir);
    }

    public function judge(Submission $submission): array
    {
        $submission->update(['status' => SubmissionStatus::Judging]);

        $language = $submission->language;
        $problem = $submission->problem;
        $testCases = $problem->testCases;
        $maxTime = $problem->time_limit;
        $maxMemory = $problem->memory_limit;

        $jobId = Str::random(16);
        $codeFile = $this->workDir . "/{$jobId}{$language->extension}";
        $execFile = $this->workDir . "/{$jobId}";

        file_put_contents($codeFile, $submission->code);

        $compileOutput = null;
        $needsCompile = $language->compile_command !== null;

        if ($needsCompile) {
            $compileResult = $this->compile($language, $codeFile, $execFile);
            $compileOutput = $compileResult['output'];

            if (!$compileResult['success']) {
                $this->cleanup([$codeFile, $execFile]);
                return [
                    'status' => SubmissionStatus::CompileError,
                    'compile_output' => $compileOutput,
                    'judge_log' => [],
                    'score' => 0,
                    'exec_time' => null,
                    'exec_memory' => null,
                ];
            }
        }

        $results = [];
        $allPassed = true;
        $maxExecTime = 0;
        $maxExecMemory = 0;

        foreach ($testCases as $testCase) {
            $result = $this->runTestCase(
                $language,
                $needsCompile ? $execFile : $codeFile,
                $testCase,
                $maxTime,
                $maxMemory,
            );

            $results[] = $result;

            if ($result['passed']) {
                $maxExecTime = max($maxExecTime, $result['exec_time']);
                $maxExecMemory = max($maxExecMemory, $result['exec_memory']);
            } else {
                $allPassed = false;
                if ($result['status'] !== SubmissionStatus::WrongAnswer) {
                    break;
                }
            }
        }

        $this->cleanup(array_filter([$codeFile, $needsCompile ? $execFile : null]));

        $finalStatus = $allPassed
            ? SubmissionStatus::Accepted
            : ($results ? $results[array_key_last($results)]['status'] : SubmissionStatus::WrongAnswer);

        $passedCount = count(array_filter($results, fn($r) => $r['passed']));
        $score = $testCases->count() > 0 ? round(($passedCount / $testCases->count()) * 100, 2) : 0;

        return [
            'status' => $finalStatus,
            'compile_output' => $compileOutput,
            'judge_log' => $results,
            'score' => $score,
            'exec_time' => $maxExecTime ?: null,
            'exec_memory' => $maxExecMemory ?: null,
        ];
    }

    private function compile(Language $language, string $codeFile, string $execFile): array
    {
        $this->pullImageSilently($language->docker_image);

        $command = str_replace(
            ['{file}', '{exec}'],
            [basename($codeFile), basename($execFile)],
            $language->compile_command,
        );

        $cmd = sprintf(
            'docker run --rm --network none -v %s:/code -w /code %s sh -c %s 2>&1',
            escapeshellarg($this->workDir),
            escapeshellarg($language->docker_image),
            escapeshellarg($command),
        );

        $output = [];
        $exitCode = 0;
        exec($cmd, $output, $exitCode);

        return [
            'success' => $exitCode === 0,
            'output' => implode("\n", $output),
        ];
    }

    private function pullImageSilently(string $image): void
    {
        static $pulled = [];
        if (!isset($pulled[$image])) {
            exec('docker pull ' . escapeshellarg($image) . ' 2>/dev/null');
            $pulled[$image] = true;
        }
    }

    private function runTestCase(
        Language $language,
        string $targetFile,
        TestCase $testCase,
        float $maxTime,
        int $maxMemory,
    ): array {
        $this->pullImageSilently($language->docker_image);
        $runCommand = str_replace(
            ['{file}', '{exec}'],
            [basename($targetFile), basename($targetFile)],
            $language->run_command,
        );

        $inputFile = $this->workDir . '/input.txt';
        file_put_contents($inputFile, $testCase->input);

        $timeoutSec = (int) ceil($maxTime) + 2;
        $memoryBytes = $maxMemory * 1024 * 1024;

        $dockerCmd = sprintf(
            'docker run --rm --network none -m %d --memory-swap %d --cpus 1.0 '
            . '-v %s:/code -w /code %s sh -c %s',
            $memoryBytes,
            $memoryBytes,
            escapeshellarg($this->workDir),
            escapeshellarg($language->docker_image),
            escapeshellarg("timeout {$timeoutSec} {$runCommand} < /code/input.txt"),
        );

        $cmd = "{$dockerCmd} 2>&1";

        $startTime = microtime(true);
        $output = [];
        $exitCode = 0;
        exec($cmd, $output, $exitCode);
        $elapsed = (microtime(true) - $startTime) * 1000;
        $elapsed = round($elapsed, 2);

        $stdout = implode("\n", $output);
        $this->cleanup([$inputFile]);

        if ($exitCode === 124) {
            return [
                'test_case_id' => $testCase->id,
                'passed' => false,
                'status' => SubmissionStatus::TimeLimitExceeded,
                'exec_time' => $maxTime * 1000,
                'exec_memory' => null,
                'output' => '',
                'expected' => $testCase->expected_output,
            ];
        }

        if ($exitCode !== 0) {
            return [
                'test_case_id' => $testCase->id,
                'passed' => false,
                'status' => SubmissionStatus::RuntimeError,
                'exec_time' => $elapsed,
                'exec_memory' => null,
                'output' => $stdout,
                'expected' => $testCase->expected_output,
            ];
        }

        $normalizedOutput = $this->normalizeOutput($stdout);
        $normalizedExpected = $this->normalizeOutput($testCase->expected_output);
        $passed = $normalizedOutput === $normalizedExpected;

        return [
            'test_case_id' => $testCase->id,
            'passed' => $passed,
            'status' => $passed ? SubmissionStatus::Accepted : SubmissionStatus::WrongAnswer,
            'exec_time' => $elapsed,
            'exec_memory' => null,
            'output' => $stdout,
            'expected' => $testCase->expected_output,
        ];
    }

    private function normalizeOutput(string $output): string
    {
        $lines = explode("\n", $output);
        $lines = array_map('rtrim', $lines);
        $lines = array_map(fn($l) => preg_replace('/\s+$/', '', $l), $lines);
        while (end($lines) === '') {
            array_pop($lines);
        }
        return implode("\n", $lines);
    }

    private function cleanup(array $files): void
    {
        foreach ($files as $file) {
            if ($file && file_exists($file)) {
                File::delete($file);
            }
        }
    }
}

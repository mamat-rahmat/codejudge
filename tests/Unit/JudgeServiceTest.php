<?php

namespace Tests\Unit;

use App\Models\Language;
use App\Models\Problem;
use App\Models\Submission;
use App\Models\TestCase as TestCaseModel;
use App\Models\User;
use App\Services\JudgeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JudgeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_normalizes_output_correctly(): void
    {
        $service = new JudgeService();
        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('normalizeOutput');
        $method->setAccessible(true);

        $this->assertEquals('hello', $method->invoke($service, "hello\n\n\n"));
        $this->assertEquals('hello', $method->invoke($service, "hello   \n"));
        $this->assertEquals("a\nb", $method->invoke($service, "a\nb\n"));
        $this->assertEquals('', $method->invoke($service, "   \n\n"));
    }
}

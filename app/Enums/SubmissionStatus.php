<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Pending = 'pending';
    case Judging = 'judging';
    case Accepted = 'accepted';
    case WrongAnswer = 'wrong_answer';
    case CompileError = 'compile_error';
    case RuntimeError = 'runtime_error';
    case TimeLimitExceeded = 'time_limit_exceeded';
    case MemoryLimitExceeded = 'memory_limit_exceeded';
}

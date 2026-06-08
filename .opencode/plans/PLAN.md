# Online Judge — Implementation Plan

## Architecture

```
User submits code → Submission (pending)
  → JudgeSubmission job dispatched to DB queue
  → JudgeService runs Docker container per test case
  → Results compared → Submission updated
```

## Database Schema

```
users (extended by Breeze)
  ├── problems (title, slug, description, difficulty, time_limit, memory_limit, is_published, user_id)
  │    └── test_cases (problem_id, input, expected_output, is_sample, order)
  ├── submissions (user_id, problem_id, language_id, code, status, score, exec_time, judge_log)
  └── languages (name, slug, extension, compile_command, run_command, docker_image, is_active)
```

## Submission Statuses

`pending → judging → accepted | wrong_answer | compile_error | runtime_error | time_limit_exceeded | memory_limit_exceeded`

## Phases

| # | Phase | Details |
|---|-------|---------|
| 1 | Breeze + Auth | `composer require laravel/breeze`, `php artisan breeze:install blade`, configure Tailwind |
| 2 | Migrations | problems, test_cases, languages, submissions tables |
| 3 | Models | Problem, TestCase, Language, Submission with relationships + factories |
| 4 | Enums + Seeders | SubmissionStatus enum, Difficulty enum, LanguageSeeder (Python + C++) |
| 5 | JudgeService | Docker sandbox — compile (C++), run per test case, enforce time/memory, compare output |
| 6 | JudgeSubmission Job | Queued job calling JudgeService, updating submission record |
| 7 | Admin CRUD | Problem + test case management, language management, admin middleware |
| 8 | User Pages | Problem list, problem detail (Monaco Editor + submit), submission history, submission detail |
| 9 | Leaderboard + Tests | Leaderboard (solved count → total time), PHPUnit feature/unit tests |

## Key Decisions

- **Docker**: Each submission runs in isolated container (--network none, memory/cpu limits)
- **Languages**: Python (interpreted), C++ (compiled then run)
- **Test cases**: Multiple individual test cases per problem with per-test-case reporting
- **Submissions**: Private — only author and admins see code
- **Leaderboard**: Rank by problems solved (desc), then total execution time (asc)
- **Web editor**: Monaco Editor with syntax highlighting for Python/C++

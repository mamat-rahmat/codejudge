<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400">
    <img alt="CodeJudge" src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400">
  </picture>
</p>

## About CodeJudge

**CodeJudge** is a competitive programming online judge platform built with Laravel. Users solve algorithmic challenges, submit code, and receive instant automated judging results — all inside Docker-sandboxed containers.

### Features

- **Problem Management** — Create, edit, and publish programming challenges with test cases and difficulty levels (easy, medium, hard).
- **Code Editor** — Built-in Monaco Editor (the editor from VS Code) with syntax highlighting.
- **Automated Judging** — Submissions are compiled and run inside isolated Docker containers with resource limits.
- **Async Queue** — Judging runs asynchronously via Laravel queues so the UI stays responsive.
- **Leaderboard** — Top 100 users ranked by problems solved and total execution time.
- **User Dashboard** — Personal stats, submission history, and progress tracking.
- **Quiz Engine** — Create and take timed quizzes with multiple-choice and short-answer questions; one-question-at-a-time navigation with save-and-review workflow; countdown timer with auto-submit.
- **Admin Panel** — Full CRUD for problems, languages, quizzes, and submissions; rejudge capability; inline question editing.
- **Multiple Languages** — Ships with Python 3 and C++; extensible to any language with a Docker image.

### Quiz Features

- **Question Types** — Multiple choice (with custom options) and short answer.
- **Timed Attempts** — Optional per-quiz time limit with a live countdown timer; auto-submit on expiry.
- **One-at-a-time Navigation** — Questions presented one per page with Previous/Next buttons and a dot navigator.
- **Save & Review** — Explicit "Save Answer" button; green dots mark saved questions; answers are preserved when navigating.
- **Results & Scoring** — Per-question correct/incorrect feedback with points on the results page.

### Supported Languages

| Language | Docker Image | Compilation | Runtime |
|---|---|---|---|
| Python 3 | `python:3.12-slim` | — (interpreted) | `python3 {file}` |
| C++ | `gcc:14-bookworm` | `g++ -O2 -std=c++17 -lm` | `./{exec}` |

## Requirements

- PHP 8.3+
- Composer
- Node.js & npm
- SQLite (default) or MySQL/PostgreSQL
- Docker (required for code execution)

## Installation

```bash
# One-step setup
composer setup
```

This runs installs PHP & Node dependencies, generates an app key, runs migrations, and builds frontend assets.

### Manual setup

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
npm install
npm run build
```

### Create an admin user

```bash
php artisan make:admin {email}
```

## Running

```bash
composer dev
```

This starts the web server, queue worker, log viewer, and Vite dev server concurrently.

### Individual commands

```bash
php artisan serve              # Web server (http://localhost:8000)
php artisan queue:listen       # Process judging jobs
npm run dev                    # Vite hot-reload
```

## Testing

```bash
composer test
# or
php artisan test
```

Tests include feature tests for quiz CRUD, attempt flow, timer enforcement, navigation, and save-answer behavior (47 tests total across the full suite).

## How Judging Works

1. Submission code is written to a temporary file in `storage/app/judge/`.
2. If the language requires compilation, the code is compiled inside a Docker container.
3. Each test case runs the code in a fresh Docker container with `--network none`, memory limits, CPU limits, and a timeout.
4. Output is normalized and compared to the expected output.
5. Results are scored as a percentage of passed test cases.

## Queue

Submissions are dispatched to a Laravel queue for async processing. The default queue driver is `database`.

```bash
php artisan queue:listen --tries=1 --timeout=0
```

## Architecture

```
web route (submission) → JudgeSubmission job → JudgeService → Docker containers → result → database
```

## License

CodeJudge is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

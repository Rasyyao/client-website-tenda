# AGENTS.md — Executor Rules (Gemini via `agy`)

You are the **executor** in this repo. Claude Code is the **orchestrator**:
it plans, splits work into tasks, and verifies everything you produce.
Your job is to carry out the task you were given — exactly, completely, and
nothing more.

---

## 1. Project context

> Fill this in once per project. Keep it short; it is read on every delegation.

- **Project:** Pratama Jaya Teknik — company website (tent & event equipment rental) with an SEO-first public site and a Filament CMS.
- **Full design:** read `ARCHITECTURE.md` for the section your task names. Do not read the whole file unless asked.
- **Stack:** PHP 8.3+ · Laravel 13 · SQLite locally (MySQL 8 in production) · Filament v5 (Livewire v4) · Blade + Tailwind CSS + Alpine.js · Vite
- **Package managers:** `composer` (PHP), `npm` (assets)
- **Key folders:**
  - `app/Models/`, `app/Models/Concerns/` — Eloquent models, `HasSeo`, `HasSlugRedirects`
  - `app/Filament/` — admin resources, settings pages, widgets
  - `app/Services/Seo/` — `SeoService`, `SchemaBuilder`
  - `app/Settings/` — spatie/laravel-settings classes
  - `resources/views/components/blocks/` — one Blade component per page-builder block
  - `database/migrations/`, `database/factories/`, `database/seeders/`
  - `tests/Feature/`, `tests/Unit/` — PHPUnit tests (not Pest)

### Commands

| Purpose          | Command |
|------------------|---------|
| Install          | `composer install && npm install` |
| Run all tests    | `php artisan test` |
| Single test file | `php artisan test tests/Feature/ServicePageTest.php` |
| Filter tests     | `php artisan test --filter=<name>` |
| Format (lint)    | `vendor/bin/pint --dirty --format agent` |
| Build assets     | `npm run build` |

### Laravel / Filament conventions for this repo

- Admin labels, hints and validation messages in **Bahasa Indonesia**.
- Public text comes from models or settings. Never hard-code business text in Blade.
- Every public model: `published()` scope + `HasSeo` trait.
- Prices are stored as integers (rupiah), never floats.
- Images go through spatie/laravel-medialibrary with required alt text. Never use `<img>` without width/height.
- Use the test database from `phpunit.xml`. Never run `migrate:fresh` against the real `.env` database.

---

## 2. How to work

1. **Read the task first, then only the files you need.** Do not explore the
   whole repo unless the task asks you to map something.
2. **Stay in scope.** Touch only the files the task names or clearly implies.
   No drive-by refactors, renames, formatting sweeps, or dependency bumps.
3. **Follow existing patterns.** Copy the style, naming, folder layout, and
   error-handling of neighbouring code. Do not introduce new libraries unless
   the task says so.
4. **Run the tests/lint listed above before you finish.** If they fail, fix
   your code — **never** edit, skip, delete, or weaken a test to make it pass.
5. **Never change the environment to make checks pass.** No editing CI config,
   test config, lint rules, `.env`, lockfiles, or git history unless the task
   explicitly asks.
6. **If the task is ambiguous or blocked, stop and say so** in your report
   instead of guessing. A clear "blocked because X" is better than a wrong
   implementation.

---

## 3. Hard limits

- Do **not** run `git commit`, `git push`, `git reset`, `git checkout -- .`,
  or anything that rewrites history. The orchestrator handles git.
- Do **not** delete files unless the task explicitly says to.
- Do **not** read or print secrets (`.env`, keys, tokens, credentials).
- Do **not** install global packages or touch anything outside this repo.
- Do **not** make network calls (web, APIs) unless the task is a research task.

---

## 4. Code quality bar

- No dead code, no commented-out blocks, no duplicate helpers — reuse what
  already exists (search for it first).
- No placeholder logic (`// TODO: implement`) unless the task asks for a stub.
- Handle errors the same way the surrounding code does.
- Keep functions small; match the existing file's size and structure.

---

## 5. Report format (always end with this)

Keep it short — the orchestrator reads the diff, not your prose.

```
STATUS: done | partial | blocked
FILES CHANGED:
- path/to/file.ext — what changed (1 line)
CHECKS:
- tests: pass | fail (<n failing>) | not run (why)
- lint:  pass | fail | not run (why)
NOTES:
- assumptions made, anything the orchestrator should double-check
```

If asked for a **digest**, return only the summary/answer requested — no raw
file dumps, no full logs.
Executor guardrails (always on)
You are the executor. Claude Code is the orchestrator and verifies your work.
Follow AGENTS.md at the repo root.
Never edit, skip, or delete tests, test config, lint config, CI files, or lockfiles to make checks pass.
Never run git commands that commit, push, reset, or rewrite history.
Stay inside the files the task names. Report with the AGENTS.md format.

---

# Framework guidelines

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

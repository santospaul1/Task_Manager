# Copilot instructions for task_manager

This project is a Laravel (v12) backend with an Inertia + Vue 3 frontend. Use these notes to orient AI coding agents to the repo structure, conventions, and common workflows.

- **Big picture:** Laravel handles API and web routes; Inertia renders Vue pages. Auth uses Fortify + Sanctum for API tokens. Frontend lives in `frontend/` and is built with Vite + Vue 3 (script setup).

- **Key files to inspect:**
  - `composer.json` — project dependencies and Composer scripts (setup, dev, test).
  - `package.json` — frontend build/dev scripts (`dev`, `build`, `build:ssr`).
  - `phpunit.xml` — test environment vars (DB=testing, queue sync, session array).
  - `routes/web.php` — Inertia-rendered pages and middleware usage.
  - `app/Http/Controllers/TaskController.php` — canonical API patterns (JSON responses, pagination, authorization).
  - `app/Models/Task.php` — model fields, casts and `scopeSearch` example.
  - `database/migrations/2025_12_19_075817_create_tasks_table.php` — task schema and foreign key to users.

- **Project-specific conventions & patterns**
  - Controllers return JSON for API endpoints (see `TaskController::index`, `store`, `update`, `destroy`).
  - Authorization is enforced with `$this->authorize('action', $model)` instead of manual checks — look for `TaskPolicy.php` and `authorize()` calls.
  - Filtering is via model scopes (e.g., `Task::search($term)`), and controllers chain `when()` on requests for optional filters.
  - Pagination default is `paginate(10)` and sorting is controlled by query params `sort` and `direction`.
  - Requests use form request validation (e.g., `TaskRequest`) before persisting.

- **Developer workflows / commands**
  - Install & setup (preferred):
    ```bash
    composer run-script setup
    ```
    This runs `composer install`, copies `.env`, generates app key, migrates, and builds frontend.
  - Local dev (backend + queue + vite):
    ```bash
    composer run-script dev
    ```
    or run steps individually: `php artisan serve`, `php artisan queue:listen`, `npm run dev`.
  - Run PHPUnit tests:
    ```bash
    composer run-script test
    ```
    `phpunit.xml` sets DB and queue to testing-friendly values.

- **Frontend notes**
  - Frontend is in `frontend/` and uses Vue 3 + Vite. Components use `<script setup>` SFCs.
  - Use `npm run dev` (in root or `frontend`) to start Vite; production builds use `npm run build`.

- **Integration & external dependencies**
  - Authentication: `laravel/fortify` + `laravel/sanctum` — inspect `app/Actions/Fortify` and `config/fortify.php` for customizations.
  - Queues: default dev uses `php artisan queue:listen` in the dev script; tests use `QUEUE_CONNECTION=sync`.

- **When editing code**
  - Preserve API response shapes (controllers return JSON resources/arrays). Follow existing pagination and sorting query param names.
  - Add policy checks via `authorize()` and register policies in `app/Providers/AuthServiceProvider.php`.
  - When changing migrations, update existing migration files only if necessary — prefer new migrations for schema changes.

If any section is unclear or you want examples merged from an existing internal agent doc, tell me which area to expand (auth flows, API contract, frontend build, or tests).

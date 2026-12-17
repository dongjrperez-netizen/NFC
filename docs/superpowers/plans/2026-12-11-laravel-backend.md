# Laravel Backend Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Laravel 12 + MySQL backend with a Blade admin to edit the card profile and social links, consumed by the Nuxt card page.

**Architecture:** `backend/` Laravel app exposes public `GET /api/card` and session-protected `/admin` Blade pages. Nuxt fetches `/api/card` via `runtimeConfig.public.apiBase`.

**Tech Stack:** Laravel 12, PHP 8.2, MySQL (XAMPP), PHPUnit feature tests (SQLite in-memory), Nuxt 4.

**Spec:** `docs/superpowers/specs/2026-12-11-laravel-backend-design.md`

## Global Constraints
- Laravel 12; PHP 8.2.12; MySQL database `nfc_card` (XAMPP, user `root`, empty password).
- Single admin, seeded from `ADMIN_EMAIL` / `ADMIN_PASSWORD`; no registration.
- Icon allow-list: facebook, messenger, instagram, github, linkedin, web.
- CORS origins from `FRONTEND_URLS` env (default `http://localhost:3000`).

## Review Focus
- Unauthenticated access to any `/admin` route → redirect to `/admin/login` (test in Task 3).
- Invalid link URL or icon not in allow-list → validation error, nothing saved (Task 4).
- Moving first link up / last link down → no-op, no error (Task 4).
- Profile photo not set → API returns `photo_url: null`, Nuxt falls back to `/images/profile.png` (Tasks 2, 5).
- API down → Nuxt page must not crash; shows fallback (Task 5).

---

### Task 1: Scaffold Laravel + schema + seeder
**Files:** `backend/` (composer create-project laravel/laravel:^12), migrations `create_profiles_table`, `create_social_links_table`; models `Profile`, `SocialLink`; `database/seeders/DatabaseSeeder.php`; `backend/.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=nfc_card`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `FRONTEND_URLS`).
**Produces:** `profiles(name,title,description,phone,email,location,portfolio_url,photo_path?)`, `social_links(name,icon,url,sort_order)`; `SocialLink::ICONS` const; seeded data equal to current `useBusinessCard.ts` values.
- [ ] create project, configure env, create DB, migrate --seed; verify rows in MySQL.

### Task 2: Public API
**Files:** `routes/api.php`, `app/Http/Controllers/Api/CardController.php`, `config/cors.php`, `tests/Feature/CardApiTest.php`.
**Produces:** `GET /api/card` → `{profile:{name,title,description,phone,email,location,portfolio_url,photo_url|null}, links:[{name,icon,url}] ordered by sort_order}`.
- [ ] test `test_card_returns_profile_and_ordered_links`, `test_photo_url_null_when_no_photo`; implement; pass.

### Task 3: Admin auth
**Files:** `app/Http/Controllers/Admin/AuthController.php`, `routes/web.php`, `resources/views/admin/layout.blade.php`, `admin/login.blade.php`, `tests/Feature/AdminAuthTest.php`.
- [ ] tests: guest `/admin` → redirect `/admin/login`; valid login → `/admin`; wrong password → error; logout works. Implement with `Auth::attempt`, `auth` middleware, `redirectGuestsTo('/admin/login')`.

### Task 4: Admin profile + links CRUD
**Files:** `Admin/ProfileController.php`, `Admin/SocialLinkController.php`, views `admin/profile.blade.php`, `admin/links/index|form.blade.php`, `tests/Feature/AdminContentTest.php`.
**Routes:** `GET/PUT /admin` (profile, photo upload to `public` disk), resource `/admin/links` (except show), `POST /admin/links/{link}/move/{direction}` (up|down).
- [ ] tests: update profile; upload photo sets `photo_path`; create link; invalid url/icon rejected; delete; move swaps sort_order; edge moves no-op. Implement; `storage:link`; pass.

### Task 5: Nuxt consumes API
**Files:** `nuxt.config.ts` (`runtimeConfig.public.apiBase`), `app/composables/useBusinessCard.ts`, `app/pages/index.vue`.
- [ ] `useBusinessCard` uses `useFetch(`${apiBase}/api/card`)`; fallback to current hardcoded data on error; vCard `N:` derived from name; photo fallback. Verify with `npx nuxi typecheck`/build and live fetch against `php artisan serve`.

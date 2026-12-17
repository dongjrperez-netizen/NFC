# Laravel Backend for NFC Business Card — Design

## Why
The card's content (profile + "Connect with me" links) is hardcoded in
`app/composables/useBusinessCard.ts`. Roger wants to update it — edit the
profile, add/edit/remove links — without touching code.

## Goals
- Profile (name, title, description, phone, email, location, portfolio URL)
  stored in MySQL and editable.
- "Connect with me" social links fully dynamic: add, edit, delete, reorder.
- A password-protected admin area in Laravel where Roger makes the changes.
- The Nuxt card page reads everything from the Laravel API.

## Non-goals
- Multiple users / multiple cards (one owner, one card).
- Admin UI inside Nuxt.
- Visitor messages, analytics, tap counts.

## Constraints (decided by Roger)
- Backend: **Laravel 12**. Database: **MySQL** (local XAMPP).
- Admin lives **in Laravel** (option 1), not Nuxt.
- Nuxt stays the public card page.
- Local env verified: PHP 8.2.12, Composer 2.9.8.

## Approaches considered
1. **Laravel admin (Blade) + public JSON API — chosen.** Simplest; standard Laravel.
2. Laravel API-only + admin inside Nuxt via Sanctum — more work, login across apps.
(Earlier Nuxt-server options — Drizzle/mysql2/Prisma — dropped: Roger chose Laravel.)

## Design
**Location:** new `backend/` folder in this repo (Laravel 12 app).
Nuxt app stays at the repo root.

**Database (`nfc_card`):**
- `profiles` — single row: name, title, description, phone, email, location,
  portfolio_url, photo_path (nullable).
- `social_links` — id, name, icon, url, sort_order, timestamps.
- `users` — Laravel default; one admin account.
- Seeder fills profile + links with the current hardcoded data, and creates
  the admin from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `backend/.env`.

**Public API:** `GET /api/card` →
`{ profile: {...}, links: [{ name, icon, url }] }`, links ordered by sort_order.
CORS allows the Nuxt origin (`http://localhost:3000` + production URL via env).

**Admin (Blade, session login):**
- `/admin/login` — email + password.
- `/admin` — edit profile form (incl. optional photo upload).
- `/admin/links` — list, add, edit, delete, move up/down.
- Icon chosen from a dropdown of the existing icon names
  (facebook, messenger, instagram, github, linkedin, web).
- Plain Blade + minimal CSS; no frontend starter kit.

**Nuxt changes:**
- `nuxt.config.ts`: `runtimeConfig.public.apiBase` (default `http://localhost:8000`).
- `useBusinessCard` fetches `/api/card` with `useFetch`; profile, links,
  phone formatting, vCard and SEO title all use the fetched data.
- Photo: use uploaded photo URL if set, else `/images/profile.png`.

## Calls made by Claude (check these)
- Photo upload included in the profile form.
- Admin is a single account created by the seeder (no registration page).
- vCard `N:` field derived from the full name instead of hardcoded.
- Icons for links stay as the existing PNGs in Nuxt `public/images/icons/`.

## Left to the builder
- Admin page styling details, validation messages, exact file layout in Laravel.

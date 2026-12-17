# Nuxt Minimal Starter

Look at the [Nuxt documentation](https://nuxt.com/docs/getting-started/introduction) to learn more.

## Setup

Make sure to install dependencies:

```bash
# npm
npm install

# pnpm
pnpm install

# yarn
yarn install

# bun
bun install
```

## Development Server

Start the development server on `http://localhost:3000`:

```bash
# npm
npm run dev

# pnpm
pnpm dev

# yarn
yarn dev

# bun
bun run dev
```

## Production

Build the application for production:

```bash
# npm
npm run build

# pnpm
pnpm build

# yarn
yarn build

# bun
bun run build
```

Locally preview production build:

```bash
# npm
npm run preview

# pnpm
pnpm preview

# yarn
yarn preview

# bun
bun run preview
```

Check out the [deployment documentation](https://nuxt.com/docs/getting-started/deployment) for more information.

## Backend (Laravel 12 + MySQL)

The card's profile and "Connect with me" links come from the Laravel app in `backend/`.

First-time setup (XAMPP MySQL must be running):

```bash
cd backend
composer install
cp .env.example .env        # then set DB_*, ADMIN_EMAIL, ADMIN_PASSWORD, FRONTEND_URLS
php artisan key:generate
php artisan migrate --seed  # creates tables, your current card data, and the admin account
php artisan storage:link    # needed for profile photo uploads
```

Run it:

```bash
cd backend && php artisan serve   # http://localhost:8000
npm run dev                       # Nuxt card at http://localhost:3000
```

- Admin: http://localhost:8000/admin (log in with ADMIN_EMAIL / ADMIN_PASSWORD)
- API used by the card: `GET http://localhost:8000/api/card`
- Tests: `cd backend && php artisan test`
- Production: set `NUXT_PUBLIC_API_BASE` (Nuxt) to the Laravel URL, and add the card's URL to `FRONTEND_URLS` (Laravel).

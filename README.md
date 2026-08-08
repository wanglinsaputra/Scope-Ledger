# Scope Ledger

Log out-of-scope client work on fixed-price and retainer projects, calculate what you are owed automatically, and share a clean receipt in one link.

Built with **Laravel 12 · Inertia.js · Vue 3 · Tailwind CSS**, backed by **Supabase Postgres**, crypto payments via **NOWPayments**, and Google login via **Socialite**.

## Features

- **Projects & logs** — create projects in any ISO 4217 currency, quick-log extra/in-scope items with hours or flat amounts, live running totals.
- **Searchable currency picker** — filter the full ISO list instead of scrolling.
- **Public receipts** — one link, no login for the reader. Renders in the reader's locale via `Intl`.
- **Watermark & Pro** — free accounts get a watermark on receipts; Pro removes it per project.
- **Crypto upgrade to Pro** — one-time payment through NOWPayments (USDT), IPN webhook verifies payment and upgrades the account.
- **Google login** — Socialite, one-click sign-in.
- **Login by email or username** — added during registration.
- **Multi-language UI** — automatic detection from `Accept-Language` / user preference via vue-i18n (English + Bahasa Indonesia, fallback to English for others).
- **Custom error pages** — themed 404/403/500 (paper background, perforated edge, localized copy).
- **Receipt-paper design** — brand palette (paper/ink/leaf/stamp), monospace numbers, reveal/slide/typewriter animations, WCAG contrast, no emoji.

## Tech Stack

| Layer | Choice |
|---|---|
| Backend | Laravel 12, Eloquent, policies, rate limiting |
| Frontend | Inertia.js + Vue 3 (Composition API), Tailwind CSS 3 |
| Auth | Breeze (session-based) + Google OAuth (Socialite) |
| DB | PostgreSQL (Supabase) |
| Payments | NOWPayments (crypto, IPN webhooks) |
| Localization | vue-i18n + `intl` / `Intl.NumberFormat` |
| Security | Row-level security (RLS) on all tables, policies, rate limiting, security headers |

## Requirements

- PHP >= 8.3 (extensions: `pdo_pgsql`, `mbstring`, `openssl`)
- Composer
- Node.js >= 20
- A Supabase Postgres database
- (Optional) NOWPayments API key + IPN secret
- (Optional) Google OAuth client credentials

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run build
```

### Database (Supabase)

The direct `db.<ref>.supabase.co` host often resolves to IPv6 only, which many local machines cannot reach. Use the **IPv4 pooler** instead:

```
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<db-password>
DB_SSLMODE=require
```

Then:

```bash
php artisan migrate --seed
```

## Running

```bash
php artisan serve && npm run dev
```

Production build: `npm run build`.

## Tests

```bash
php artisan test
```

test configuration expects a Postgres connection (see `phpunit.xml`). The suite covers auth (email + username + Google), project/log CRUD, public receipts, watermark gating, NOWPayments checkout + IPN webhook, security gates, ownership isolation, locale detection, settings, and legal pages.

> Tests run against a **separate `scope_test` database** so production data is never wiped. Do not point test config at the production database.

## Configuration

| Variable | Purpose |
|---|---|
| `NOWPAYMENTS_API_KEY` | Create payments via **NOWPayments API** |
| `NOWPAYMENTS_IPN_SECRET` | HMAC-SHA512 verification of IPN webhooks |
| `GOOGLE_CLIENT_ID` | Google OAuth |
| `GOOGLE_CLIENT_SECRET` | Google OAuth |
| `GOOGLE_REDIRECT_URI` | `http://localhost/auth/google/callback` |

> **Security:** never commit `.env`. The demo credentials shown in this README's history are placeholders — generate fresh secrets before production.

## Routes

Public: `/` (landing, `/terms` `/privacy` `/receipt/{token}`.

Authenticated: `/dashboard` `/projects` `/projects/{id}` `/upgrade` `/settings` `/profile`.

Webhooks: `POST /payments/webhook/nowpayments` (CSRF-exempt, HMAC-verified).

## License

Released under the [MIT License](LICENSE).
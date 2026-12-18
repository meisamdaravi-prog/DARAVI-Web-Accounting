# DARAVI Web Accounting — Experimental MVP
A bilingual, modular web accounting and commerce prototype intended for deployment on a VPS.

## Stack
- Laravel 11 / PHP 8.3 REST API
- Vue 3 + Vite + TypeScript-ready JavaScript frontend
- PostgreSQL 16
- Redis (queue/cache)
- Nginx + Docker Compose
- PWA manifest and service worker

## Quick start (VPS)
1. Install Docker Engine and Docker Compose plugin.
2. Copy `.env.example` to `.env` and set strong unique passwords and `APP_KEY`.
3. Run `docker compose up -d --build`.
4. Run migrations and seed demo data:
   `docker compose exec app php artisan migrate --seed`
5. Open `http://YOUR_VPS_IP` (configure DNS + HTTPS before exposing real data).

The first boot may take several minutes while Composer and npm dependencies are installed.

## Demo login
The seeder creates:
- Email: `admin@example.test`
- Password: `ChangeMe-Immediately-123!`

Change this password immediately. Demo credentials must never be used on a public production server.

## Important
This is an experimental foundation, not a production-ready accounting package. Before real operation:
- complete statutory/tax invoice integrations for the applicable jurisdiction;
- independently review authentication, authorization, backups, restore, audit logs and payment flows;
- configure HTTPS, firewall, SSH hardening, secrets, monitoring and off-site backups;
- validate accounting postings with a qualified accountant and signed acceptance tests.

See `docs/` for the detailed Persian and English code documentation.

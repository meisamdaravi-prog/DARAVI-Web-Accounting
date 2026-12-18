# Comprehensive Code Documentation — DARAVI Web Accounting

## 1. Purpose and scope
This repository is an experimental MVP foundation for an integrated accounting, sales, purchasing, inventory and online-store system. It is designed to run on a VPS and support iterative development. It is not a production-certified accounting application.

## 2. Architecture
The application uses a Modular Monolith approach: one Laravel application and one PostgreSQL database, with domain boundaries expressed through models, controllers and API routes. This keeps the MVP operationally simple while leaving room for future service extraction.

Components:
- Frontend: Vue 3, Vite and responsive CSS.
- Backend: Laravel 11 REST API.
- Database: PostgreSQL 16.
- Queue/cache: Redis.
- Web server: Nginx.
- Deployment: Docker Compose.
- PWA: web manifest and service worker shell caching.

## 3. Repository layout
- `app/Models`: Eloquent domain models.
- `app/Http/Controllers/Api`: API endpoints and request validation.
- `routes/api.php`: experimental API route definitions.
- `database/migrations`: relational schema.
- `database/seeders`: initial demo records.
- `resources/js`: Vue application and client-side behavior.
- `resources/css`: theme tokens, responsive layout and UI styling.
- `public`: PWA assets and icons.
- `docker`: PHP image and Nginx configuration.
- `scripts`: database backup and restore scripts.
- `docs`: Persian and English documentation.

## 4. Data domains
### Users
The `users` table stores user identity and activation state. The MVP uses Laravel Sanctum personal access tokens. Fine-grained roles and permissions are not fully implemented and must be completed before real use.

### Parties
The `parties` table supports customer, supplier or both. Credit limit is stored as master data only; credit exposure, aging and approval workflows remain future work.

### Products
The `products` table stores SKU, name, unit, purchase/sale prices, tax rate, stock quantity and store publication state. Multi-warehouse stock, batches, reservations, stock counts and full inventory workflows are not implemented yet.

### Invoices
`invoices` and `invoice_items` store invoice headers and lines. Invoice creation runs in a database transaction. Sales validate and reduce stock; purchases increase stock. This is prototype behavior and does not yet cover the full order-to-cash cycle, delivery, returns, voiding, split payments, advanced pricing or automatic journal generation.

### General ledger
`accounts` stores a hierarchical chart of accounts. `journal_entries` and `journal_lines` represent double-entry journal records. The API validates that total debits equal total credits. Automatic journal posting from every business event and period locking are not implemented yet.

### Audit trail
`audit_logs` is a starter audit table. Production must route all sensitive events through a centralized audit service, strengthen immutability at the database and off-host storage layers, and cover all access and mutation events.

## 5. Available API
All endpoints except login require `auth:sanctum`:
- `POST /api/login`
- `GET /api/me`
- `POST /api/logout`
- `GET /api/dashboard`
- `GET|POST /api/parties`
- `GET|PUT|PATCH /api/parties/{party}`
- `GET|POST /api/products`
- `PUT|PATCH /api/products/{product}`
- `GET|POST /api/invoices`
- `GET /api/invoices/{invoice}`
- `GET|POST /api/journals`

List endpoints use Laravel pagination. Inputs are validated. Next steps include API versioning, authorization policies, rate limiting, idempotency keys for financial operations and an OpenAPI contract.

## 6. Visual themes
Four CSS-variable themes are provided:
- Cream (`cream`): warm background and light surfaces.
- Dark gray (`dark`): dark interface with light contrast.
- Light blue (`sky`): soft blue background.
- Corporate navy (`navy`): formal blue palette.

The selected theme is persisted in browser localStorage. The UI is Persian RTL and responsive across desktop, tablet and mobile. The brand icon is a custom SVG asset.

## 7. PWA
`manifest.webmanifest` defines application name, direction, colors and icons. `sw.js` caches the application shell. API responses are deliberately excluded from caching to avoid stale or private financial data. Offline document creation and background synchronization are not implemented; they require explicit conflict-resolution, idempotency and duplicate-prevention rules.

## 8. Backup and restore
- `scripts/backup.sh` creates a compressed PostgreSQL dump.
- `scripts/restore.sh` requires explicit confirmation before restoring.
- Backups are stored under `backups/` and excluded from Git.

For a real VPS:
1. Copy backups off-host.
2. Encrypt backup files and restrict access.
3. Schedule cron jobs and alert on success/failure.
4. Test restores periodically.
5. Include uploaded documents and encryption keys in the backup plan.
6. Define and prove RPO and RTO through restore drills.

## 9. VPS deployment
1. Provision a Linux VPS with suitable resources.
2. Install Docker Engine and Compose.
3. Place the repository on the server.
4. Copy `.env.example` to `.env` and replace all secrets.
5. Generate a secure `APP_KEY`.
6. Run `docker compose up -d --build`.
7. Run `php artisan migrate --seed`.
8. Configure DNS, TLS/HTTPS, firewall and off-host backups.

The included Compose configuration exposes plain HTTP on port 80. A TLS-enabled reverse proxy, restricted database access, firewall and VPS hardening are mandatory before real operation.

## 10. Security and known limitations
- Change the demo password immediately.
- Sanctum tokens are stored in localStorage; evaluate secure HttpOnly cookie authentication with CSRF protection or a stronger token policy for production.
- Fine-grained RBAC, role composition, expiring permissions, segregation of duties and multi-step approvals are incomplete.
- Live bank, payment gateway, messaging, transactional email and tax-platform integrations are not enabled.
- Full Persian fiscal numbering and date handling are not implemented.
- Monetary values use decimal columns; currency, rounding and FX rules must be formally defined.
- Financial calculations require reference test cases and accountant review.

## 11. Development roadmap
1. Full RBAC, role composition and permission expiry.
2. Posting engine mapping business events to ledger accounts.
3. Cash drawers, shifts, banks, cheques, receipts/payments and reconciliation.
4. Purchasing, orders, goods receipt and full inventory.
5. In-store and online sales workflows.
6. Tax compliance exports and official integrations.
7. Cost/profit centers, budgeting and report builder.
8. Jalali fiscal years, period close and closed-period enforcement.
9. Thermal printing, PDF, QR and print history.
10. Automated, security, load and disaster-recovery tests.

## 12. Coding standards
- Keep accounting rules in service/domain layers, not Vue components.
- Run every financial operation in a database transaction.
- Emit audit events for every ledger or stock mutation.
- Never physically delete a posted invoice; correct it through a linked adjustment document.
- Validate and authorize every API request; add idempotency to financial commands.
- Unit and feature tests for financial calculations are mandatory.

# 09 — Implementation Roadmap / نقشه راه پیاده‌سازی

## Stage 0 — Repository and baseline
- Preserve existing prototype code and tag/backup the current state.
- Add this documentation package under `docs/`.
- Inspect current migrations, models, controllers and tests; classify reusable, rewrite and obsolete parts.
- Do not assume README claims equal implemented functionality.

## Stage 1 — Foundation
- Organizations, branches, fiscal years/periods and user membership.
- Authentication, OTP, RBAC and resource scoping.
- Settings, audit foundation, error codes and idempotency infrastructure.
- Database migration conventions and test harness.

## Stage 2 — Accounting foundation
- Chart of accounts and analytic dimensions.
- Fiscal period controls and document numbering.
- Posting rules and versioning.
- Journal engine, balancing and reversal.
- Audit atomicity and immutability controls.

## Stage 3 — Parties and products
- Party records and roles.
- Credit settings.
- Product categories, products, units and conversions.
- Price lists and account mappings.

## Stage 4 — Inventory and treasury
- Warehouses and movement ledger.
- Moving weighted average and balance projection.
- Cashboxes, banks, POS clearing and treasury movements.
- Payments, payment lines and many-to-many allocations.
- Reconciliation and concurrency tests.

## Stage 5 — Purchasing and sales
- Purchase and purchase return.
- Sales and sales return.
- Invoice snapshots.
- Atomic posting across source document, inventory, treasury, accounting and audit.
- Mixed payment and credit-limit enforcement.

## Stage 6 — Reporting and operations
- Reconciliation reports and exports.
- Transactional outbox and notification adapters.
- Backup/PITR, restore drills and monitoring.
- Role-filtered help and operational documentation.

## Stage 7 — Controlled VPS testing
- Deploy to the intended test VPS (preferably >= 4 GB RAM).
- Seed non-production test data.
- Run end-to-end, concurrency, security and restore tests.
- Fix defects before adding deferred modules.

## Stage 8 — Office migration
- Prepare physical server and LAN/VPN.
- Restore and verify.
- Pilot with limited users.
- Controlled cutover and post-cutover reconciliation.

## Definition of done for each module
A module is done only when:
- domain rules are documented,
- schema and constraints are reviewed,
- API and authorization are implemented,
- tests pass,
- audit and failure handling are covered,
- user interface is usable in Persian RTL,
- reports reconcile,
- operational notes are updated.

## Immediate next technical deliverables
1. Final domain model and ERD.
2. Detailed schema dictionary with keys, constraints and indexes.
3. Payment/allocation lifecycle specification.
4. Purchase and sales posting matrix.
5. API contracts and error-code catalogue.
6. Migration plan from the current prototype without destructive data loss.

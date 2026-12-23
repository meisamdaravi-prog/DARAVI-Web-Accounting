# 00 — System Overview / نمای کلی سامانه

## 1. Purpose / هدف
DARAVI is a modular web-based accounting and operational system for a bakery business. Its first release is an experimental but genuinely operational core. The project prioritizes financial correctness, traceability, security and recoverability over feature breadth.

داراوی یک سامانه حسابداری و عملیاتی تحت وب و ماژولار برای کسب‌وکار نانوایی است. نسخه نخست باید آزمایشی اما واقعاً قابل‌استفاده باشد. صحت مالی، قابلیت رهگیری، امنیت و بازیابی بر توسعه قابلیت‌های جانبی اولویت دارند.

## 2. Deployment direction / مسیر استقرار
1. **Now:** isolated experimental deployment on a VPS for development and controlled testing.
2. **Later target:** physical server located in the company office; accounting access restricted to the office LAN.
3. Remote access to the office server MUST use an approved VPN or secure tunnel, then application authentication.
4. The public information website is separate from the accounting core. Phase 1 storefront is informational only; it does not accept online orders.

## 3. Phase 1 scope / محدوده فاز اول
- Identity, organizations, branches and access control.
- Parties and customer/supplier records.
- Products, units and centrally managed prices.
- Purchase and sales documents.
- Inventory movements and moving-average valuation.
- Cash, bank, POS clearing and payment allocation.
- Automatic balanced accounting entries.
- Audit trail, reports, backup and operational monitoring.
- Persian RTL interface, Solar Hijri presentation, four themes and PWA.

## 4. Deferred scope / خارج از فاز اول
Payroll, detailed production planning, tax filing, full CRM/HRM, fixed assets, BI warehouse, native Android application, online ordering and payment gateway integration are deferred. The schema may reserve extension points, but these modules must not delay the core.

## 5. Business rules
- Sales may be cash, credit or mixed.
- Guest/cash customer is cash-only and cannot receive a credit facility.
- Credit sales require an identified party and an available credit limit.
- Flour is issued to a shift and unused quantity is returned. Actual consumption equals issued minus returned.
- Detailed bread production is not modeled in phase 1. Do not invent production output or material consumption records.
- Inventory valuation uses moving weighted average by product and warehouse.
- The seven-character product code is stored as text. Its internal composition is already defined by the business and MUST NOT be guessed.

## 6. Core invariants
1. A posted journal entry is balanced.
2. A posted financial or inventory record is immutable; corrections use linked reversal/correction records.
3. A financial operation is idempotent.
4. A sale's financial, stock and accounting effects are committed atomically.
5. Customer credit sales do not create cash/bank movements.
6. External notifications cannot roll back a committed financial operation.
7. Every business query and mutation is scoped to an authorized organization and, where applicable, branch.
8. Reports are derived from posted source records and can be rebuilt.

## 7. Technology baseline
Proposed stack: Laravel 11, Vue 3, PostgreSQL 16, Redis, REST API, PWA, Nginx and PHP-FPM. Use a modular monolith. Pin exact compatible dependency versions during implementation and record them in lock files.

## 8. Success definition
The core is successful when purchase, sale, mixed payment, inventory valuation, treasury, accounting, party balances, access control, audit, reporting and backup/restore work end-to-end and pass the acceptance tests in `07-testing-and-acceptance.md`.

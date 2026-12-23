# 08 — Architecture Decisions and Open Questions / تصمیمات و موارد باز

## 1. Accepted baseline decisions
| ID | Decision |
|---|---|
| ADR-001 | Use a modular monolith for phase 1. |
| ADR-002 | Use Laravel, Vue, PostgreSQL, Redis and PWA as the proposed stack. |
| ADR-003 | VPS is for experimental testing; final target is office-hosted LAN/VPN. |
| ADR-004 | Keep public informational storefront separate from accounting core. |
| ADR-005 | Use automatic balanced posting for routine validated business operations. |
| ADR-006 | Posted financial and inventory records are immutable; correct by reversal/correction. |
| ADR-007 | Moving weighted average is the inventory valuation method. |
| ADR-008 | Solar Hijri fiscal year runs Farvardin through Esfand. |
| ADR-009 | Product code is a seven-character string; do not infer its segments. |
| ADR-010 | Detailed production, payroll, tax, CRM/HRM, fixed assets, BI and native Android are deferred. |
| ADR-011 | External notifications use transactional outbox. |
| ADR-012 | RPO <= 1 hour and RTO <= 8 hours are recovery objectives. |

## 2. Decisions still required before final schema
These are intentionally not guessed:
1. Exact organization/branch document-number format and reset rules per document type.
2. Whether a fiscal period can be reopened, by whom, with what dual control and audit.
3. Exact chart-of-accounts template and default mappings per organization.
4. Tax/VAT behavior in phase 1, including whether tax is disabled, configurable or legally required for the business.
5. Whether customer advances and supplier advances use dedicated control accounts and how they are allocated.
6. Treatment of POS fees, settlement deductions, chargebacks and failed/cancelled card transactions.
7. Refund approval thresholds and whether cash refunds require dual approval.
8. Exact credit-limit calculation (open invoices only or also unallocated exposure/overdue balances).
9. Stock count variance approval and valuation policy.
10. Whether flour issue/return is recorded as internal warehouse movement, shift custody balance or both.
11. Rounding policy for currency, quantity, unit conversion and invoice line totals.
12. OTP delivery provider, recovery flow and production session policy.
13. Required retention period for audit, financial documents, logs and backups.
14. Backup destination, encryption key custody and restore operator permissions.
15. Whether PostgreSQL RLS will be enabled after application-level tenant scoping is proven.
16. Exact invoice/return snapshot fields and legal print format.
17. Whether partial invoice posting is prohibited (recommended: prohibit; post complete document).
18. Branch-specific pricing and effective-date conflict resolution.
19. Accounting treatment for discounts, returns and sales incentives.
20. Exact API compatibility and deployment versions at implementation time.

## 3. Important design cautions
- `payments`, `payment_lines`, `payment_allocations` and treasury movements must be modeled as distinct but linked concepts.
- Do not collapse receivable/payable, payment and cash movement into one table.
- Do not use a mutable `current_debt` field as the source of truth; derive balances from posted entries and allocations.
- Do not store only a single payment method on the invoice if mixed payment is supported.
- Do not claim a row-level CHECK enforces cross-row journal balance.
- Do not use `MAX()+1` for document numbering.
- Do not assume an inventory balance cache is authoritative.
- Do not allow direct public-storefront database access.

## 4. Decision process
Each resolved item should become an ADR with:
- context,
- decision,
- alternatives,
- consequences,
- date,
- status,
- owner.
Update this document and relevant schema/workflow documents when a decision changes.

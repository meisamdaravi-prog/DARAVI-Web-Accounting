# 04 — Database Standards / استانداردهای پایگاه داده

## 1. Engine and encoding
PostgreSQL 16, UTF-8. Use ICU/Persian collation where supported and tested. Database timezone handling must be explicit; application timezone is `Asia/Tehran`.

## 2. Data types
| Meaning | Type |
|---|---|
| Primary keys | `BIGINT` identity |
| Idempotency / correlation identifiers | `UUID` |
| Money | `NUMERIC(20,4)` |
| Quantity / rate | `NUMERIC(20,6)` |
| Product code | `VARCHAR(7)` |
| Operational date | `DATE` |
| Event timestamp | `TIMESTAMPTZ` |
| Flexible structured metadata | `JSONB` (not for core relational facts) |

Never use `FLOAT`, `REAL` or JavaScript floating-point arithmetic as authoritative money calculations. Serialize money safely in APIs (decimal string recommended).

## 3. Tenant and branch scope
Business tables SHOULD carry `organization_id`; branch-specific records SHOULD also carry `branch_id`. Enforce ownership with composite foreign keys where practical, e.g. a line's `(organization_id, invoice_id)` must reference a parent with the same organization.

Application query scopes are mandatory but are not a substitute for relational constraints. PostgreSQL Row Level Security may be added as defense in depth after connection-pooling/session-context behavior is proven.

## 4. Foreign keys and deletion
- Posted financial records: `ON DELETE RESTRICT`.
- Reference data: soft deactivation preferred over deletion.
- Cascade delete is prohibited across posted financial, inventory or audit records.
- Composite unique keys should include tenant scope.
- System records must be protected from accidental modification.

## 5. Accounting constraints
Journal line check:
```sql
CHECK (
  (debit > 0 AND credit = 0)
  OR
  (credit > 0 AND debit = 0)
)
```
A journal entry must balance before posting. Since a normal row-level CHECK cannot validate a sum across child rows, enforce through a transaction-safe posting service and, if selected, a deferred constraint trigger. Do not assume a simple CHECK can guarantee document-level balance.

Accounts that are group/header accounts cannot accept journal lines. Inactive accounts cannot be used for new postings. Posted entries are immutable.

## 6. Inventory constraints
- Quantity must be positive for movement lines; direction is represented by transaction type/sign policy.
- Product and warehouse must belong to the same organization.
- Negative stock is disabled by default.
- Balance projection must be reconcilable to the movement ledger.
- Lock balance rows or use a safe serializable/locking strategy for concurrent issues.

## 7. Idempotency and uniqueness
Every retryable financial command carries a client-generated UUID idempotency key. Persist it with organization and operation scope. Repeated requests return the original result, not a second posting.

Examples of uniqueness candidates:
- `(organization_id, idempotency_key)`
- `(organization_id, source_type, source_id, posting_purpose)`
- `(organization_id, branch_id, fiscal_year_id, document_type, document_number)`

Finalize exact keys after schema and business numbering rules are approved.

## 8. Indexing
Start with indexes supporting:
- organization + branch + operational date,
- organization + document number,
- organization + party + date,
- organization + product + warehouse,
- source type + source ID,
- payment allocation foreign keys,
- journal account + date,
- outbox status + available_at.

Use `EXPLAIN (ANALYZE, BUFFERS)` on representative queries. Avoid speculative indexes without workload evidence.

## 9. Core table groups (conceptual)
- Identity: `users`, `organizations`, `branches`, membership and role tables.
- Accounting: `accounts`, analytic dimensions/accounts/rules, `journal_entries`, `journal_lines`, posting rule tables, fiscal periods and sequences.
- Parties: `parties`, `party_roles`, contacts, addresses, bank accounts and credit settings.
- Products: categories, products, units, conversions, prices and account mappings.
- Inventory: warehouses, locations, transactions/items, balances, transfers, adjustments, counts, shift issues/returns.
- Treasury: cashboxes, bank accounts, payments, payment lines, allocations, treasury movements, POS settlements and reconciliations.
- Sales/purchase: document headers, lines, immutable snapshots, returns.
- Cross-cutting: audit, outbox, settings, files, reports and monitoring.

This list is a conceptual map, not a final migration schema. Final ERD, exact columns and constraints require a dedicated schema review.

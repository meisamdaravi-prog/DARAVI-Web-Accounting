# 02 — Application Architecture / معماری نرم‌افزار

## 1. Architecture style
Use a **Modular Monolith**. Modules share one deployment and PostgreSQL database but expose explicit application/domain boundaries. Do not split into microservices in phase 1.

## 2. Logical components
```text
Browser / PWA
    |
Nginx (TLS, request limits)
    |
Laravel Application
    |-- HTTP / API layer
    |-- Authentication & Authorization
    |-- Application Services (use cases)
    |-- Domain Modules
    |-- Persistence / Repositories
    |-- Transaction Coordinator
    |-- Outbox Publisher
    |
PostgreSQL 16  <----> Redis (cache / queue)
    |
Private file storage (exports, attachments, backup staging)
```

## 3. Layer rules
- Controllers validate transport shape and call application services. They MUST NOT implement accounting calculations.
- Application services coordinate a use case and transaction.
- Domain services own business rules such as posting, allocation and valuation.
- Repositories/persistence adapters isolate database operations.
- Policies and middleware enforce access, but application services MUST also verify resource scope for sensitive operations.
- UI validation improves usability; server validation is authoritative.

## 4. Transaction boundary
A sale that changes inventory and creates accounting effects MUST execute in one PostgreSQL transaction:
1. lock/validate relevant business records,
2. reserve or verify document number,
3. create invoice and immutable line snapshots,
4. create inventory movements and update balance projection,
5. create payment and allocation records, if any,
6. create journal entry and lines,
7. write audit event,
8. mark operation posted,
9. commit.

If any mandatory step fails, the whole transaction rolls back. Notifications and other external calls happen after commit through the transactional outbox.

## 5. Outbox
Write an `outbox_messages` row in the same transaction as the business event. A worker later sends SMS/email/messenger notifications. Store provider response metadata without secrets. Use retry with backoff, deduplication and terminal failure state. External provider downtime MUST NOT reverse a committed sale.

Suggested fields:
`id`, `organization_id`, `event_type`, `aggregate_type`, `aggregate_id`, `deduplication_key`, `payload_json`, `status`, `attempt_count`, `available_at`, `processed_at`, `last_error_code`, timestamps.

## 6. Posting engine
Use versioned posting rules rather than hard-coded account IDs. A posting request includes source type, source ID, purpose, organization, branch, fiscal year and idempotency key. The engine resolves effective rule version, validates mappings and creates a balanced journal entry.

Posting key uniqueness should prevent duplicate posting, e.g. unique `(organization_id, posting_key)` and/or a unique source-purpose scope. Exact constraints must be finalized with the schema.

## 7. Numbering
Document sequence allocation MUST be atomic and concurrency-safe. Lock the sequence row (`SELECT ... FOR UPDATE`) within the transaction. Scope is defined by document type, organization, branch and fiscal year as applicable. Never calculate the next number using `MAX(number)+1`.

## 8. Immutability and correction
Posted journal entries, posted inventory transactions and posted source documents cannot be edited or deleted through application flows. Corrections create linked reversal/correction documents with reason, actor and timestamp. Draft records may be edited under permission and audit rules.

## 9. Reporting
Operational reports read from posted records or rebuildable projections. Reports MUST NOT become a second source of truth. Heavy analytics must not run unrestricted against OLTP; future BI may use a separate read model/warehouse.

## 10. API conventions
- Version APIs under `/api/v1`.
- Use resource authorization on every endpoint.
- Return stable error codes, not only translated message strings.
- Use pagination and bounded filters.
- Use idempotency keys for retryable financial commands.
- Never expose internal exception traces in production responses.
- Publish OpenAPI contracts alongside implementation.

## 11. Suggested module namespaces
```text
app/Modules/Accounting/
app/Modules/Inventory/
app/Modules/Treasury/
app/Modules/Sales/
app/Modules/Purchasing/
app/Modules/Parties/
app/Modules/Products/
app/Modules/Identity/
app/Modules/Audit/
app/Modules/Integrations/
```
Exact directory structure may be adapted, but module ownership and dependency direction must remain explicit.

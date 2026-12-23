# 07 — Testing and Acceptance / آزمون و معیار پذیرش

## 1. Test pyramid
- Unit: calculations, validation, posting rules, allocation, weighted average.
- Feature/API: permissions, document lifecycle and error contracts.
- Integration: PostgreSQL constraints, Redis queue, outbox and provider adapters.
- Concurrency: numbering, credit limit, stock issue and idempotent retries.
- UI: RTL, Persian date, themes, responsive layouts and keyboard use.
- Operational: backup, restore, monitoring and release rollback.

## 2. Mandatory financial tests
1. Posted journal entry with debit != credit is rejected.
2. Journal line with both debit and credit positive is rejected.
3. Group account cannot receive a posting.
4. Duplicate idempotency key cannot create duplicate financial effects.
5. Posted journal/inventory records cannot be edited or deleted.
6. Reversal produces exact opposite accounting effect and references original.
7. Sales return and refund are distinct linked operations.
8. Credit sale does not create cash/bank movement.
9. POS settlement transfers balance from clearing to bank.
10. Cash-to-bank transfer is not revenue or expense.

## 3. Inventory tests
- Receipt recalculates moving average correctly.
- Issue uses current average.
- Transfer preserves total carrying value.
- Negative stock is rejected by default.
- Balance projection equals the sum of posted movements.
- Concurrent issue cannot oversell available stock.
- Shift flour consumption equals issued minus returned.
- Returned flour is not counted as consumption.

## 4. Payment allocation tests
- One payment can be allocated across multiple invoices.
- One invoice can be settled by multiple payments.
- Allocation cannot exceed payment amount.
- Allocation cannot exceed invoice due amount.
- Unallocated advance is represented explicitly.
- Concurrent allocations cannot over-settle a document.

## 5. Security tests
- Cross-organization reads and writes are rejected.
- Branch, warehouse, cashbox and bank scopes are enforced.
- Direct API calls cannot bypass UI permissions.
- Disabled user and revoked session are rejected.
- OTP expires, is single-use and enforces attempt limits.
- Sensitive values are absent from logs.
- Audit failure rolls back a financial transaction.

## 6. Performance targets (initial test goals)
| Operation | Target |
|---|---:|
| Common page response | < 2 seconds |
| Post ordinary invoice | < 3 seconds |
| Stock lookup | < 1 second |
| Simple report | < 5 seconds |
These are test goals, not guarantees. Define test data volume and concurrency before measuring. Financial correctness takes precedence over speed.

## 7. End-to-end acceptance scenario
Given a supplier purchase of flour, a partial supplier payment, a customer sale with mixed cash/POS/credit settlement, and a shift flour issue/return:
- purchase stock and payable are correct,
- supplier payment allocation and treasury are correct,
- sale revenue, receivable, COGS and stock are correct,
- POS clearing is correct,
- credit limit is respected,
- flour consumption is correct,
- all journal entries balance,
- audit records exist,
- reports reconcile to source ledgers,
- backup restore reproduces the accepted state.

## 8. Release gate
A release cannot be accepted if any critical financial, authorization, cross-tenant, audit, backup/restore or data-integrity test fails.

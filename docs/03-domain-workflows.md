# 03 — Domain Workflows / گردش‌کارهای کسب‌وکار

## 1. Purchase receipt
1. Operator creates a purchase draft with supplier and item lines.
2. Server validates supplier, product permissions, units, quantities, prices and tax configuration if enabled.
3. On posting, inventory receipt is created and weighted average cost is recalculated.
4. Payable is created for the supplier.
5. Any paid amount creates payment, treasury movement and allocation records.
6. Accounting posting is generated from configured rules.
7. Audit event is committed atomically.

A purchase on credit creates a payable, not a cash movement. Payment is a separate event and may settle one or multiple documents.

## 2. Sale
1. Select customer or system guest-cash party.
2. Guest customer is restricted to cash settlement.
3. For credit component, validate identity, credit permission and available limit under concurrency-safe locking.
4. Validate product, price, discount, stock and branch/warehouse scope.
5. Post invoice, inventory issue, payment records and accounting entries in one transaction.
6. Create outbox notification after the business transaction is committed.

Example for a fully cash sale of 100 with cost 60:
```text
Dr Cash / POS Clearing / Bank             100
    Cr Sales Revenue                          100

Dr Cost of Goods Sold                       60
    Cr Inventory                                60
```
The exact debit account depends on payment method and configured mapping.

## 3. Mixed payment
A single invoice may be settled by multiple payment methods. Model the invoice receivable separately from the payment events. `payment_allocations` links payments to invoices and supports partial allocation.

Invariant:
`SUM(allocations for a payment) <= payment amount`
and, for a fully settled invoice:
`SUM(allocations to invoice) = invoice amount due`.

Do not store a single payment method as the only settlement representation on an invoice.

## 4. Receipts and payments
- Receipt/payment is a treasury event and a separate financial document.
- Allocations connect it to one or more receivables/payables.
- Unallocated amount remains customer/supplier advance or unapplied balance according to configured policy.
- Customer credit is not cash and must not create a cashbox/bank transaction.
- Every treasury movement maps to a journal posting.

## 5. POS lifecycle
At card acceptance:
```text
Dr POS Clearing (Funds in Transit)
    Cr Accounts Receivable / Sales Settlement
```
At bank settlement:
```text
Dr Bank
    Cr POS Clearing (Funds in Transit)
```
Fees, deductions and discrepancies require explicit settlement lines; do not silently net them into the bank receipt.

## 6. Inventory valuation
Use moving weighted average by product and warehouse. On receipt:
`new_average = (old_qty * old_average + received_qty * received_unit_cost) / (old_qty + received_qty)`.
Use decimal arithmetic in PostgreSQL/application decimal library; never binary float for money or quantity.

On issue, value at the current average. Transfers preserve total inventory value: reduce source at its current average and receive at transferred carrying value; destination average is recalculated. Negative stock is prohibited by default.

`inventory_transactions` is the authoritative movement ledger. `inventory_balances` is a rebuildable projection/cache. Cost layers may be retained for traceability, but FIFO is not the valuation policy.

## 7. Shift flour issue and return
- Shift opening: issue flour in kilograms to the shift.
- Shift closing: record unused flour returned.
- Actual consumption = issued − returned.
- Record operator, warehouse, shift, time, quantity and reason.
- Flag abnormal flour-to-sales ratio for review.
- Do not generate detailed production batches or fabricated bread output in phase 1.

## 8. Returns and refunds
Sales return requires reference to original invoice/lines where possible, reason and manager approval according to policy. Return creates reversing stock and accounting effects. Refund is a separate payment outflow and must be linked to the return. A return does not automatically imply that cash has already been refunded.

Purchase returns similarly reverse payable/inventory effects and link to original purchase.

## 9. Fiscal period
Fiscal year follows Solar Hijri Farvardin through Esfand. Store operational date as Gregorian `DATE`; present Solar Hijri in UI. Posting must reject closed periods unless an authorized controlled reopening process exists. Period close/reopen policy remains to be finalized.

## 10. Document state model
Suggested lifecycle:
`draft -> posted -> reversed/corrected`
A posted record is never transitioned back to draft. Use explicit reversal/correction records. Failed validation leaves the document draft or rolls back the posting attempt.

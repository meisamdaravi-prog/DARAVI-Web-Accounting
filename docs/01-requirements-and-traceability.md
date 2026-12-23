# 01 — Requirements and Traceability / نیازمندی‌ها و ردیابی

## 1. Phase classification
| Capability | Phase 1 | Notes |
|---|---:|---|
| Organizations / branches | Yes | Multi-tenant-ready from the beginning |
| IAM, roles, permissions, OTP | Yes | Server-side enforcement mandatory |
| Parties and roles | Yes | Customer, supplier and other roles |
| Products, units, prices | Yes | Seven-character code remains opaque text |
| Purchase / purchase return | Yes | Inventory and accounting integrated |
| Sales / sales return | Yes | Cash, credit and mixed settlement |
| Inventory ledger | Yes | Moving weighted average |
| Treasury / receipts / payments | Yes | POS clearing account supported |
| General ledger | Yes | Automatic balanced posting |
| Audit and security logs | Yes | Separate purposes and retention |
| Reports / Excel / PDF | Yes | Posted data is authoritative |
| Backup / restore | Yes | Restore testing required |
| Help center | Basic | Role-filtered documentation |
| Payroll / tax / detailed production | No | Phase 2 |
| CRM / HRM / fixed assets / BI | No | Later |
| Online ordering / gateway | No | Later; separate public storefront |
| Native Android | No | PWA first |

## 2. Module map
| Module | Responsibility |
|---|---|
| CORE | Organization, branch, fiscal calendar, shared primitives |
| IAM | Users, authentication, OTP, sessions, authorization |
| PTY | Parties, contacts, addresses, credit settings |
| PRD | Products, categories, units, conversions, prices |
| PUR | Purchases and purchase returns |
| SAL | Sales, sales returns and invoice snapshots |
| INV | Warehouses, movements, balances and valuation |
| TRS | Cashboxes, banks, payments, receipts and allocations |
| ACC | Chart of accounts, journals and posting engine |
| AUD | Audit and security events |
| RPT | Read-only reporting and exports |
| CFG | Scoped settings and effective-dated configuration |
| INT | Outbox and external integrations |
| BKP | Backup metadata and restore operations |
| HLP | Searchable role-aware help |

## 3. Traceability matrix
| Requirement | Owning module(s) | Evidence / acceptance |
|---|---|---|
| No unbalanced posted journal | ACC | DB/service tests reject imbalance |
| No duplicate posting | ACC, INT | Idempotency/concurrency tests |
| Credit limit enforced | PTY, SAL | Concurrent credit sale test |
| Stock cannot go negative by default | INV, PUR, SAL | Concurrent stock issue test |
| Moving average correct | INV | Multi-receipt and transfer tests |
| Mixed payments allocate exactly | TRS, SAL | Allocation sum and remainder tests |
| POS settlement clears in-transit balance | TRS, ACC | Posting and reconciliation test |
| Cross-org access blocked | CORE, IAM | Negative API and FK tests |
| Audit is atomic for financial actions | AUD | Rollback test |
| Notification failure does not undo sale | INT | Outbox retry test |
| Restore meets RPO/RTO targets | BKP | Timed restore exercise |
| Persian date display correct | CORE/UI | Calendar boundary tests |

## 4. Requirement IDs
Use stable IDs in issues, tests and docs:
- `FIN-*`: accounting and financial integrity.
- `SAL-*`: sales.
- `PUR-*`: purchasing.
- `INV-*`: inventory.
- `TRS-*`: treasury.
- `SEC-*`: security and access.
- `OPS-*`: operations and backup.
- `UI-*`: user interface and accessibility.

Example: `FIN-001 — Every posted journal entry MUST balance to zero.`

## 5. Acceptance ownership
A feature is not complete merely because its UI exists. Each requirement must have:
1. a domain rule,
2. a server-side implementation,
3. database constraints where practical,
4. automated tests,
5. audit behavior,
6. documented failure behavior.

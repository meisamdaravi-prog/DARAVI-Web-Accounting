# DARAVI Web Accounting — Architecture Documentation v2.0
# مستندات معماری حسابداری تحت وب داراوی — نسخه ۲٫۰

**Status / وضعیت:** Architecture baseline for review — not an implementation specification yet  
**Scope / دامنه:** Experimental working core on VPS, with a migration path to an office-hosted LAN/VPN deployment.

## Important
This package supersedes the *initial design notes* as the current architecture baseline. It does **not** declare the existing Laravel codebase compliant. Existing code must be audited and adapted incrementally. Do not run destructive migrations against existing data.

## Documents
| File | Purpose |
|---|---|
| `00-overview.md` | Goals, scope, principles and system context |
| `01-requirements-and-traceability.md` | Phase boundaries and requirement-to-module mapping |
| `02-architecture.md` | Modular monolith, components and transaction boundaries |
| `03-domain-workflows.md` | Purchase, sales, payment, inventory and shift workflows |
| `04-database-standards.md` | Data types, tenancy, constraints and indexing rules |
| `05-security-and-access-control.md` | Authentication, authorization, audit and network security |
| `06-deployment-and-operations.md` | VPS test environment and office deployment target |
| `07-testing-and-acceptance.md` | Test strategy and acceptance criteria |
| `08-decisions-and-open-questions.md` | Accepted decisions, deferred decisions and unresolved items |
| `09-implementation-roadmap.md` | Safe implementation sequence |

## Recommended repository layout
```text
docs/
  README.md
  00-overview.md
  01-requirements-and-traceability.md
  02-architecture.md
  03-domain-workflows.md
  04-database-standards.md
  05-security-and-access-control.md
  06-deployment-and-operations.md
  07-testing-and-acceptance.md
  08-decisions-and-open-questions.md
  09-implementation-roadmap.md
```

## Normative language
- **MUST**: mandatory requirement.
- **SHOULD**: recommended unless a documented reason exists.
- **MAY**: optional.
- A statement marked **Proposed** is not final until approved and reflected in the decision log.

## Version history
- `2.0.0` — consolidated architecture baseline, replacing assumptions from early prototype notes.

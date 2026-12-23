# 05 — Security and Access Control / امنیت و کنترل دسترسی

## 1. Trust boundaries
The accounting core is a private business application. The future public storefront MUST be isolated from the core and MUST NOT connect directly to its database. Any later integration uses a narrowly scoped authenticated API.

## 2. Authentication
- Username and password, with password hashing using framework-supported modern defaults.
- OTP challenge for login or sensitive actions according to policy.
- OTP stored as a hash, short expiry (initial proposal: 2 minutes), one-time use, attempt limits and resend throttling.
- Never log OTP, password, session token, API key or provider secret.
- Session tokens stored hashed where custom session storage is used.
- Revoke sessions on password reset, account disablement or security incident.

The exact OTP channel/provider and recovery process must be selected before production.

## 3. Authorization
Use RBAC with organization/branch scope and resource-level restrictions. Suggested roles:
`system_admin`, `org_admin`, `branch_manager`, `accountant`, `sales_operator`, `sales_manager`, `warehouse_operator`, `warehouse_manager`, `cashier`, `treasury_manager`, `report_viewer`.

Roles are templates, not a substitute for checking scope. Every endpoint MUST verify:
1. authenticated user,
2. active organization membership,
3. branch membership when branch-scoped,
4. permission for action,
5. access to the specific resource (warehouse, cashbox, bank account, report, etc.).

Never rely on hidden menu items or frontend route guards for security.

## 4. Approval
Approval workflows are required only for selected actions (e.g. sales returns/refunds, exceptional credit or stock adjustments). The requester cannot approve their own request where separation of duties is required. Any material change to the requested content invalidates prior approvals.

Routine purchase/sale/receipt/payment posting is automatic when all configured rules and validations pass; accountant approval is not a general prerequisite.

## 5. Audit
Audit events for financial operations are written in the same database transaction. If mandatory audit persistence fails, the business transaction rolls back.

Audit fields should include organization, branch, actor, event code, module, subject type/ID, sanitized before/after values, correlation/request ID, IP, user agent and timestamp. Sensitive values must be redacted.

Audit immutability should be reinforced through a restricted DB role, append-only application design and optionally database triggers/hash chaining with an external anchor. Application-level conventions alone are insufficient.

## 6. Network and host
- VPS test environment: firewall deny-by-default; SSH only on the configured administrative port; do not expose development server port publicly.
- Final office deployment: accounting service reachable only from LAN and approved VPN/tunnel networks.
- VPN is an additional network boundary, not a replacement for application authentication.
- HTTPS/TLS, secure cookies, CSRF protection, rate limits, secure headers and request size limits.
- PostgreSQL and Redis are not publicly exposed.
- Docker containers run as non-root where practical; secrets are injected at runtime, never baked into images.
- Separate database roles for migrations, application runtime, backup and reporting where practical.

## 7. Incident readiness
Maintain security logs, alert on repeated login failures, unusual privilege changes, disabled users, backup failures and unexpected network exposure. Document credential rotation, session revocation and restore-from-clean-backup procedures.

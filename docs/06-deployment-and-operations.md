# 06 — Deployment and Operations / استقرار و عملیات

## 1. Environments
- Local development: isolated developer environment.
- VPS staging: experimental test environment; no assumption that it is production-ready.
- Office production: physical server on company premises, LAN-only with VPN/secure tunnel for remote users.

## 2. VPS staging constraints
The currently known VPS1 is resource-constrained (1 vCPU and approximately 1 GB RAM). Avoid adding heavyweight services or unnecessary containers there. The intended test VPS is at least 4 GB RAM. Keep the existing environment stable until a planned migration.

Do not expose Laravel's development server to the public internet. If used temporarily, bind it to loopback and access via SSH tunnel. Production-like testing should use Nginx/PHP-FPM.

## 3. Production topology (target)
```text
Office LAN / Approved VPN
          |
      Firewall
          |
       Nginx
          |
     PHP-FPM / Laravel
       |          |
 PostgreSQL      Redis
       |
 Encrypted backup target (separate failure domain)
```
The public informational website is hosted separately and has no direct database access to the accounting core.

## 4. Configuration and secrets
- Keep `.env` out of Git.
- Commit `.env.example` with placeholders only.
- Restrict secret file permissions.
- Use distinct secrets per environment.
- Rotate credentials after suspected exposure.
- Do not store gateway/SMS secrets in database plaintext or logs.

## 5. Backup and recovery
Target objectives:
- RPO: at most 1 hour.
- RTO: at most 8 hours.

Proposed production strategy: PostgreSQL base backups plus continuous WAL archiving and point-in-time recovery (PITR). `pg_dump` is useful for logical export, migration and selective recovery, but is not a substitute for a tested PITR strategy where the RPO target requires it.

Backups must be encrypted, stored outside the primary server's failure domain, and have separately protected encryption keys. Test restoration at least monthly and after major database changes. Monitor backup age, WAL archive failures and storage capacity.

## 6. Monitoring
Monitor CPU, memory, swap, disk, PostgreSQL, Redis, queue backlog, HTTP error rate, certificate expiry, backup age, failed jobs and security events. Alert immediately on backup failure or unexpected public exposure.

## 7. Release management
Every release must record:
- semantic version,
- Git commit,
- change log,
- dependency lock files,
- migration notes,
- test results,
- backup/restore readiness,
- rollback or forward-fix plan.

Database migrations are not automatically reversible. For destructive or data-transforming migrations, provide a verified backup and explicit recovery plan before execution.

## 8. Office migration
Before moving from VPS to the office server:
1. provision and harden hardware/OS,
2. verify UPS, cooling, disk redundancy and network,
3. restore a production-like backup,
4. validate DNS/certificates and VPN,
5. run end-to-end acceptance tests,
6. conduct user training,
7. perform controlled cutover with a freeze window,
8. verify balances, inventory and document counts after cutover.

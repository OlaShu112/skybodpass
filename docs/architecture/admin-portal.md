# Super Admin Portal

Central management system for Skybod Healthcare Ltd. Front end: `frontend/src/modules/*`; API: `api/app/Modules/*`, all under `/api/admin/...`.

## What is built

| Area | Capabilities |
|---|---|
| Shell | Collapsible sidebar (13 groups, ~100 items, icon-only mode), topbar search over navigation, user menu with sign out, workspace switcher, permission-aware navigation |
| Dashboard | Key figures, compliance donut, 10-day verification activity, live queue preview; widgets can be shown/hidden per user |
| Users | Create, read, update, delete, suspend, reactivate; filtered views for carers/workers, providers, administrators, staff, referral partners, suspended; server-side search, sort, pagination |
| Roles & access | Create/edit/delete roles with granular permissions, assign/remove roles, permission catalogue, active sessions (revoke), login history, security events, audit log |
| Verification queue | Filters (status, priority, assignee, document type, organisation, dates, my cases), priority ordering, assignment and bulk assignment, secure document preview, approve, reject (reason required), request correction (reason required), escalate to a senior officer, evidence attachment, full review history |
| Evidence | Auto reference `EV-YYYY-000001`, append-only versions, SHA-256 integrity check on download, access history, retention before deletion, private storage |
| Traffic light | Green / amber / red / grey per carer and provider, score, placement eligibility, passports view, overrides (time-limited, reasoned, audited), expiring documents, history |
| Organisations | Franchises and independent businesses (CRUD + approve/suspend/reactivate); territories with postcode overlap detection |

Everything else in the sidebar is present as a "coming soon" placeholder so navigation stays stable as modules are built.

## Traffic-light rules (`ComplianceStatusService`)

- **Grey** - nothing submitted yet (not assessed; not cleared for placement).
- **Red** - a mandatory document is expired or rejected, or a *critical* mandatory requirement is missing (placement blocked).
- **Amber** - a mandatory requirement is expiring soon, pending review, or a non-critical one is missing (requires assessment).
- **Green** - all mandatory requirements verified and in date (eligible, subject to other booking rules).

Status is cached on the user and refreshed on every decision, on override changes, and nightly by `php artisan compliance:refresh` (also marks lapsed documents as expired).

## Security design notes

- Every `/api/admin/*` route needs `auth:sanctum`, `permission:admin.access` and a specific permission. The UI hides what a user cannot do, but the API is the enforcement point.
- Only a Super Admin can assign or remove the Super Admin role, and the last Super Admin cannot be removed. Admins cannot suspend or delete themselves.
- Evidence and compliance documents live on the private disk and are streamed only through authorised endpoints.
- Suspending a user deletes their sessions and tokens immediately.
- Audit events: user, role, assignment, verification, evidence, override, organisation and territory changes.

## Known limits / next

- Multi-factor authentication, email verification and password reset are not yet built (Authentication phase).
- Document preview and evidence upload need real files; the demo seed creates records without files.
- Malware scanning on upload (Documents module) is not implemented yet; uploads are validated by type and size only.
- Dashboard compliance counts use cached columns; very large datasets will want pre-aggregation.

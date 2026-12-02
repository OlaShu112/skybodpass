# Changelog

## [Unreleased]
### Added
- Settings module: app title, footer text, app/favicon/login logos, Role Management tab.
- Profile: edit name, phone, avatar; change password.
- Public homepage at `/`; admin portal moved to `/admin`.
- Permissions `settings.view`, `settings.manage`.

## [Unreleased]
### Added
- Super Admin Portal: collapsible navigation (13 groups), configurable dashboard, user management CRUD, roles and permissions (create roles, assign to users), sessions, login history, audit logs.
- Central verification queue (assign, bulk assign, priority, preview, approve, reject with reason, request correction, escalate) and versioned, checksummed evidence management.
- Traffic-light compliance (green/amber/red/grey), compliance passports, requirements, overrides, expiry monitoring, nightly `compliance:refresh`.
- Franchises, independent businesses and territories CRUD with postcode overlap detection.
- `skybod:create-super-admin` command; seeded demo data is local-only.
- Project foundation: Laravel API (`api/`), Vue 3 + TypeScript frontend (`frontend/`), MySQL schema.
- Multi-tenant base: tenants, territories, tenant membership, `X-Tenant` workspace resolution, tenant-scoped models.
- Sanctum SPA authentication with login throttling and workspace switching.
- Brand theme tokens (blue / light blue / navy / emerald).
- Docs, infrastructure templates (Nginx, deploy/rollback, backups, queue worker) and GitHub Actions CI.

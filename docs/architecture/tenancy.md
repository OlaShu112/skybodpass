# Multi-tenant architecture

**Style:** multi-tenant modular monolith (single Laravel app, single MySQL database, shared schema).

- A `tenants` row is the head office, a franchise (`type=franchise`, `parent_id` = head office) or an independent business.
- One `users` account spans the platform; `tenant_user` holds membership and the role per tenant (workspace switching).
- The SPA sends the active workspace slug in `X-Tenant`. `ResolveTenant` middleware verifies membership and sets `TenantContext`.
- Tenant-owned models use `BelongsToTenant`: a global scope filters every query by `tenant_id` and sets it on create.
- Cross-tenant access (workforce sharing, head office oversight) must be explicit, granted and audited, never implicit.

## Open decisions
- Granular permissions package (e.g. spatie/laravel-permission) vs. custom.
- Territory-level scoping within a franchise tenant.
- Shared worker data model across tenants (compliance passport ownership).

# skybod-care-pass

Multi-tenant healthcare workforce, franchise and business management platform for Skybod Healthcare Ltd (Skybod Care Pass).

| Layer | Tech |
|---|---|
| Frontend | Vue 3, TypeScript, Vite, Pinia, Vue Router, Vitest, Playwright |
| Backend | Laravel 12 (PHP 8.2+), Sanctum SPA auth, REST API |
| Database | MySQL / MariaDB |
| Cache/queues (prod) | Redis |

```
skybod-care-pass/
├── api/              Laravel PHP backend (REST API)
├── frontend/         Vue 3 SPA
├── docs/             requirements, architecture, database, security, QA, testing, deployment, user guides
├── infrastructure/   nginx, scripts, monitoring, backups
└── .github/workflows CI
```

## Setup

Or in one go: `DB_USERNAME=root DB_PASSWORD=secret ./setup.sh`

The full scope of work is in `docs/requirements/project-deliverables.md`.

### 1. Database
```sql
CREATE DATABASE skybodpass CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Backend
```bash
cd api
composer install
cp .env.example .env        # then set DB_USERNAME / DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan serve           # http://localhost:8000
```

### 3. Frontend
```bash
cd frontend
npm install
npm run dev                 # http://localhost:5173 (proxies /api to Laravel)
```

Demo logins (password `password`, **local development only**; never seeded outside `APP_ENV=local`):

| Account | Role |
|---|---|
| `admin@skybodpass.test` | Super Admin (everything, can create and assign roles) |
| `senior@skybodpass.test` | Senior Compliance Officer |
| `officer@skybodpass.test` | Compliance Officer |

In staging/production create the first Super Admin with
`php artisan db:seed --class=RolesAndPermissionsSeeder` then
`php artisan skybod:create-super-admin you@example.com "Your Name"`.

After migrating run `php artisan storage:link` (logos and avatars). The public site is at `/`, the portal at `/admin`; see `docs/architecture/settings-profile-site.md`.

The Super Admin Portal is described in `docs/architecture/admin-portal.md`; the permission list is in `docs/security/role-permission-matrix.md`.

## Architecture (foundation)

- **Multi-tenant modular monolith.** A `Tenant` is the head office, a franchise or an independent business. One `User` account can belong to many tenants with a role per tenant (`tenant_user`), enabling workspace switching.
- **Server-side isolation.** The SPA sends the active workspace in the `X-Tenant` header; the `ResolveTenant` middleware verifies membership and sets the `TenantContext`. Tenant-owned models use the `BelongsToTenant` trait, which applies a global scope and auto-sets `tenant_id`.
- **Auth.** Sanctum cookie-based SPA authentication with login throttling.
- **Brand theme.** Design tokens live in `frontend/src/styles/theme.css`.

| Role | Colour | Hex |
|---|---|---|
| Primary | Blue | `#005EB8` |
| Secondary | Light blue | `#41B6E6` |
| Sidebar / headings | Dark navy | `#0F172A` |
| Success / compliance | Emerald | `#059669` |
| App background | Very light blue | `#F0F7FF` |
| Cards / forms | White | `#FFFFFF` |

## Tests
```bash
cd api && php artisan test
cd frontend && npm test
```

## Next steps
Per the deliverables scope: existing-system assessment, then modules in order (auth hardening/MFA, roles & permissions, territories, recruitment, compliance passport, placements, invoicing, referrals, subscriptions).

# Application modules (35)

The API (`api/app/Modules/<Module>`) and frontend (`frontend/src/modules/<Module>`) share the same module names.

**API module layout:** `Http/Controllers`, `Models`, `Services`, `Policies`, `Database/Migrations`, `Routes/api.php`, `Tests`.
`App\Providers\ModuleServiceProvider` auto-loads each module's `Routes/api.php` (under `/api`) and migrations.

**Frontend module layout:** `views`, `components`, `stores`, `services`, `routes.ts` (auto-registered by `src/router`).

| Group | Modules |
|---|---|
| Platform core | Authentication, Platform, Tenancy, Security, Audit, Settings, Support |
| Organisation | Organisations, HeadOffice, Franchises, Territories, Businesses |
| People and clients | Workers, Providers, Clients, CRM |
| Recruitment and compliance | Recruitment, Onboarding, Compliance, References |
| Work | Workforce, Jobs, Placements, Scheduling, Timesheets |
| Money | Invoicing, Finance, Royalties, Referrals, Subscriptions |
| Comms and ops | Communication, Notifications, Automation, Documents, Reports |

**Implemented so far:** Authentication (login/logout/me, user management), Security (roles, permissions, assignments, sessions, login history), Audit (audit log), Tenancy (tenants, workspace switching, isolation), Franchises and Businesses (CRUD + status), Territories (CRUD + postcode overlap), Compliance (verification queue, evidence, traffic light, passports, requirements, overrides), Platform (dashboard, health). See `admin-portal.md`. All others are empty scaffolds.

**Rule:** modules talk to each other through services and events, not by reaching into each other's tables. Tenant-owned models use `BelongsToTenant`.

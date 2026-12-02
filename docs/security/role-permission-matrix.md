# Role and permission matrix

Generated from `PermissionRegistry` and `RolesAndPermissionsSeeder`. **Super Admin** implicitly holds every permission and cannot be edited. Custom roles are created in the portal (Security & Access Control > Roles) and are not listed here.

| Permission | Super Admin | Compliance Officer | Senior Compliance Officer | Head Office Staff |
|---|:---:|:---:|:---:|:---:|
| **Platform** | | | | |
| `admin.access` | ✔ | ✔ | ✔ | ✔ |
| `dashboard.view` | ✔ | ✔ | ✔ | ✔ |
| **Users** | | | | |
| `users.view` | ✔ |  |  | ✔ |
| `users.create` | ✔ |  |  | ✔ |
| `users.update` | ✔ |  |  | ✔ |
| `users.delete` | ✔ |  |  |  |
| `users.suspend` | ✔ |  |  |  |
| **Roles & assignments** | | | | |
| `roles.view` | ✔ |  |  |  |
| `roles.create` | ✔ |  |  |  |
| `roles.update` | ✔ |  |  |  |
| `roles.delete` | ✔ |  |  |  |
| `roles.assign` | ✔ |  |  |  |
| **Verification queue** | | | | |
| `verification.view` | ✔ | ✔ | ✔ | ✔ |
| `verification.assign` | ✔ |  | ✔ |  |
| `verification.review` | ✔ | ✔ | ✔ |  |
| `verification.escalate` | ✔ |  | ✔ |  |
| **Evidence** | | | | |
| `evidence.view` | ✔ | ✔ | ✔ |  |
| `evidence.upload` | ✔ | ✔ | ✔ |  |
| `evidence.download` | ✔ | ✔ | ✔ |  |
| `evidence.delete` | ✔ |  | ✔ |  |
| **Compliance** | | | | |
| `compliance.view` | ✔ | ✔ | ✔ | ✔ |
| `compliance.manage` | ✔ |  | ✔ |  |
| `compliance.override` | ✔ |  | ✔ |  |
| **Franchises** | | | | |
| `franchises.view` | ✔ |  |  | ✔ |
| `franchises.create` | ✔ |  |  |  |
| `franchises.update` | ✔ |  |  |  |
| `franchises.delete` | ✔ |  |  |  |
| `franchises.status` | ✔ |  |  |  |
| **Territories** | | | | |
| `territories.view` | ✔ |  |  | ✔ |
| `territories.create` | ✔ |  |  |  |
| `territories.update` | ✔ |  |  |  |
| `territories.delete` | ✔ |  |  |  |
| **Independent businesses** | | | | |
| `businesses.view` | ✔ |  |  | ✔ |
| `businesses.create` | ✔ |  |  |  |
| `businesses.update` | ✔ |  |  |  |
| `businesses.delete` | ✔ |  |  |  |
| `businesses.status` | ✔ |  |  |  |
| **Audit & security** | | | | |
| `audit.view` | ✔ |  |  |  |
| `security.view` | ✔ |  |  |  |
| `security.manage` | ✔ |  |  |  |
| **Settings** | | | | |
| `settings.view` | ✔ |  |  |  |
| `settings.manage` | ✔ |  |  |  |

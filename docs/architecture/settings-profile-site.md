# Settings, profile and public site

## URLs
| URL | Purpose |
|---|---|
| `/` | Public homepage (`Platform/views/HomeView.vue`), also `/privacy`, `/terms` |
| `/login` | Sign in |
| `/admin` | Super Admin portal (all portal routes are mounted here by `underAdmin()`) |
| `/admin/settings`, `/admin/settings/branding`, `/admin/settings/roles` | App settings and Role Management |
| `/admin/profile`, `/admin/profile/password` | Edit profile, change password |

## API
| Method | Endpoint | Auth | Notes |
|---|---|---|---|
| GET | `/api/public/settings` | none, throttled | title, footer, logo URLs |
| GET | `/api/admin/settings/app` | `admin.access` + `settings.view` | |
| POST | `/api/admin/settings/app` | `admin.access` + `settings.manage` | multipart; `remove_*` flags |
| GET | `/api/profile` | session | |
| POST | `/api/profile` | session | name, phone, avatar (≤2MB), `remove_avatar` |
| PUT | `/api/profile/password` | session, 6/min | current password required, min 10 chars mixed case + number |

## Branding
Stored in the `settings` table (cached). Images live on the public disk (`branding/`, `avatars/`) and are served from `/storage`, so run `php artisan storage:link`. SVG uploads are rejected.

## Homepage content
Contact details and sign-up links are in `frontend/src/modules/Platform/siteConfig.ts`. Sign-up links are `mailto:` stop-gaps until registration exists. Privacy and Terms pages are placeholders awaiting approved text.

## Permissions
`settings.view` and `settings.manage`. Super Admin has them implicitly; tick them on custom roles. After upgrading run `php artisan db:seed --class=RolesAndPermissionsSeeder`.

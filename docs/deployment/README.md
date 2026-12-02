# Deployment
Target: Ubuntu VPS, Nginx, PHP-FPM, MySQL/MariaDB, Redis, Laravel queue workers + scheduler (cron), SSL/TLS.
Environments: development, testing, staging, production.
Config templates: `/infrastructure`. Pipeline: `.github/workflows`.

## Release outline
1. CI passes on `main`.
2. Deploy to staging, smoke test.
3. Deploy to production (`infrastructure/scripts/deploy.sh`), run migrations, restart workers.
4. Rollback: `infrastructure/scripts/rollback.sh` (previous release symlink + restore backup if a migration must be reversed).

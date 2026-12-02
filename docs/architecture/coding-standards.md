# Coding standards
- PHP: PSR-12 enforced with Laravel Pint (`composer pint`). Feature tests for every endpoint; tenant-isolation test for every tenant-owned model.
- TypeScript: strict mode, `<script setup lang="ts">`, Pinia for state, one folder per business module under `src/modules`.
- Money is stored as integer pence. Rates, royalties, bonuses and tax rates are configurable data, never constants; historical values are preserved on records.
- Git: feature branches, pull requests, CI must pass before merge. Conventional commit messages.

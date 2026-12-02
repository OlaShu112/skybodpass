# Security Policy

This repository contains a healthcare workforce platform handling personal and compliance data (UK GDPR applies).

## Reporting a vulnerability
Do not open a public issue. Email the project owner privately with details and reproduction steps. Expect an acknowledgement within 2 working days.

## Baseline controls
- Server-side tenant isolation on every tenant-owned record.
- Sanctum session auth, CSRF protection, API rate limiting.
- Secrets only in `.env` (never committed). Rotate any credential that is exposed.
- Demo seed accounts and the `password` password are for local development only and must never exist in staging or production.

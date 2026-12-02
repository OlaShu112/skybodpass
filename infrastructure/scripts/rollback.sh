#!/usr/bin/env bash
# Roll back to a previous git ref. Database restores are manual: see infrastructure/backups.
set -euo pipefail
REF="${1:?Usage: rollback.sh <git-ref>}"
cd "$(dirname "$0")/../.."
git checkout "$REF"
./infrastructure/scripts/deploy.sh

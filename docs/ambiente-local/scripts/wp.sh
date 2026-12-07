#!/usr/bin/env bash
# Roda o WP-CLI no ambiente local. Exemplo: ./scripts/wp.sh plugin list
set -euo pipefail
cd "$(dirname "$0")/.."
if [ -t 0 ] && [ -t 1 ]; then
  exec docker compose --progress quiet run --rm --no-deps wpcli wp "$@"
else
  exec docker compose --progress quiet run --rm --no-deps -T wpcli wp "$@"
fi

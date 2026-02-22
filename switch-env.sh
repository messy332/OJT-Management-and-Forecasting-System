#!/usr/bin/env bash
set -euo pipefail

if [[ $# -ne 1 ]]; then
  echo "Usage: ./switch-env.sh [mysql|supabase]" >&2
  exit 1
fi

case "$1" in
  mysql) src=".env.mysql" ;;
  supabase) src=".env.nextgen" ;;
  *) echo "Invalid target: $1 (use mysql or supabase)" >&2; exit 1 ;;
 esac

if [[ ! -f "$src" ]]; then
  echo "Missing source env file: $src" >&2
  exit 1
fi

cp -f "$src" .env
printf 'Switched .env to %s (%s)\n' "$1" "$src"

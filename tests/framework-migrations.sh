#!/usr/bin/env bash
# Exercise only the framework migrations on a new disposable file.
set -euo pipefail
db=$(mktemp --suffix=.sqlite)
trap 'rm -f -- "$db"' EXIT
export APP_ENV=testing DB_CONNECTION=sqlite DB_DATABASE="$db" DB_URL='' CACHE_STORE=array SESSION_DRIVER=array
export APP_CONFIG_CACHE="$db.config"
files=()
for file in database/migrations/0001_*.php; do
    files+=("--path=$file")
done
test "${#files[@]}" -eq 3
php artisan migrate "${files[@]}"
php artisan migrate:rollback "${files[@]}"
php -r '$db = new PDO("sqlite:".getenv("DB_DATABASE")); exit((int) $db->query("SELECT count(*) FROM sqlite_master WHERE type=\"table\" AND name NOT IN (\"migrations\",\"sqlite_sequence\")")->fetchColumn());'
php artisan migrate
php artisan migrate:status

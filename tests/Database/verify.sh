#!/usr/bin/env bash
# From repo root. All connections are created here. No existing DB option.
set -euo pipefail
dir=$(mktemp -d)
container=''
cleanup() {
  if [[ -n "$container" ]]; then docker rm -fv "$container" >/dev/null; fi
}
trap cleanup EXIT
export APP_ENV=testing APP_CONFIG_CACHE="$dir/config.php" CACHE_STORE=array SESSION_DRIVER=array QUEUE_CONNECTION=sync MAIL_MAILER=array
export APP_URL=http://localhost APP_DEBUG=false DB_COLLATION=utf8mb4_unicode_ci DB_CHARSET=utf8mb4
export APP_KEY="base64:$(openssl rand -base64 32)"
export DB_URL='' DB_SOCKET='' DB_HOST=127.0.0.1 DB_DATABASE="$dir/check.sqlite" DB_CONNECTION=sqlite
case "${1:-sqlite}" in
  sqlite) touch "$DB_DATABASE" ;;
  mysql:8.4|mariadb:11.4)
    export DB_CONNECTION=mysql DB_DATABASE=phase01a_check DB_USERNAME=fixture
    DB_PASSWORD=$(openssl rand -hex 24)
    export DB_PASSWORD MYSQL_PASSWORD="$DB_PASSWORD"
    container=$(docker run -d --rm -p 127.0.0.1::3306 -e MYSQL_RANDOM_ROOT_PASSWORD=yes -e MYSQL_DATABASE="$DB_DATABASE" -e MYSQL_USER="$DB_USERNAME" -e MYSQL_PASSWORD "$1")
    DB_PORT=$(docker port "$container" 3306/tcp | cut -d: -f2)
    export DB_PORT
    for i in {1..90}; do
      if php -r 'new PDO("mysql:host=127.0.0.1;port=".getenv("DB_PORT").";dbname=phase01a_check", "fixture",getenv("DB_PASSWORD"));' >/dev/null 2>&1; then break; fi
      sleep 1
    done ;;
  *) exit 2 ;;
esac
git archive 45f5ce4e850ae3e9f41cb5e824f0895b80496226 database/migrations | tar -x -C "$dir"
php tests/Database/verify.php "$dir/database/migrations"
# Laravel's console exception renderer can exit successfully after a failed assertion.
test -e "$dir/verified"

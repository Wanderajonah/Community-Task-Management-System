#!/usr/bin/env bash
# Banda CTMS local dev launcher.
# Loads .env, ensures the standalone MariaDB (port 3307) is running,
# then (re)starts the PHP built-in server on port 8080.
set -euo pipefail
cd "$(dirname "$0")"

if [ -f .env ]; then
  set -a
  # shellcheck disable=SC1091
  . ./.env
  set +a
fi

DB_PORT="${DB_PORT:-3307}"
DB_USERNAME="${DB_USERNAME:-app}"
DB_PASSWORD="${DB_PASSWORD:-}"
DATADIR="$(pwd)/mysql_data"
SOCKET="$DATADIR/mysql.sock"

# ---- MariaDB (bundled instance, only when a local data dir exists) ----
if [ ! -d "$DATADIR" ]; then
  echo "No $DATADIR found - skipping bundled MariaDB."
  echo "Using an external MySQL on 127.0.0.1:$DB_PORT (e.g. WAMP/XAMPP)."
  echo "Import database/sql/schema.sql and database/sql/mockdata.sql into your MySQL first."
elif pgrep -f "mariadbd.*$DATADIR" > /dev/null 2>&1; then
  echo "MariaDB already running on 127.0.0.1:$DB_PORT"
else
  setsid nohup mariadbd --no-defaults \
    --datadir="$DATADIR" \
    --socket="$SOCKET" \
    --port="$DB_PORT" \
    --bind-address=127.0.0.1 \
    --pid-file="$DATADIR/mysql.pid" \
    > /tmp/opencode/mariadb3307.log 2>&1 < /dev/null &
  echo "Starting MariaDB on 127.0.0.1:$DB_PORT..."
  for _ in $(seq 1 20); do
    mysqladmin -h127.0.0.1 -P"$DB_PORT" -u"$DB_USERNAME" -p"$DB_PASSWORD" ping > /dev/null 2>&1 && break
    sleep 1
  done
  mysqladmin -h127.0.0.1 -P"$DB_PORT" -u"$DB_USERNAME" -p"$DB_PASSWORD" ping > /dev/null 2>&1 \
    && echo "MariaDB is up." || { echo "MariaDB failed to start (see /tmp/opencode/mariadb3307.log)"; exit 1; }
fi

# ---- PHP built-in server ----
pkill -f "php -S localhost:8080 -t public" 2> /dev/null || true
sleep 1
setsid nohup env \
  DB_HOST="${DB_HOST:-127.0.0.1}" \
  DB_PORT="$DB_PORT" \
  DB_DATABASE="${DB_DATABASE:-ctms_banda}" \
  DB_USERNAME="$DB_USERNAME" \
  DB_PASSWORD="$DB_PASSWORD" \
  APP_URL="${APP_URL:-http://localhost:8080}" \
  APP_ENV="${APP_ENV:-development}" \
  GOOGLE_CLIENT_ID="${GOOGLE_CLIENT_ID:-}" \
  GOOGLE_CLIENT_SECRET="${GOOGLE_CLIENT_SECRET:-}" \
  php -S localhost:8080 -t public > /tmp/opencode/php-server.log 2>&1 < /dev/null &

echo "Starting PHP server on http://localhost:8080 ..."
sleep 2
if curl -s -o /dev/null http://localhost:8080/; then
  echo "OK: http://localhost:8080"
else
  echo "PHP server failed to start (see /tmp/opencode/php-server.log)"; exit 1
fi

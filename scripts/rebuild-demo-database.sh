#!/usr/bin/env bash

set -Eeuo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SNAPSHOT_FILE="${ROOT_DIR}/database/snapshots/zonaclic-demo-baseline.dump"
CHECKSUM_FILE="${SNAPSHOT_FILE}.sha256"
BACKUP_DIR="${ROOT_DIR}/database/backups"
TIMESTAMP="$(date -u +%Y%m%dT%H%M%SZ)"
PRE_RESTORE_BACKUP="${BACKUP_DIR}/before-demo-rebuild-${TIMESTAMP}.dump"

cd "${ROOT_DIR}"

if [[ "${1:-}" != "--force" ]]; then
    echo "Uso: ./scripts/rebuild-demo-database.sh --force" >&2
    echo "La opción --force confirma que deseas reemplazar la base de datos demo." >&2
    exit 2
fi

if [[ ! -f "${ROOT_DIR}/.demo-environment" ]] || ! grep -q '^ZONACLIC_DEMO_ENVIRONMENT=1$' "${ROOT_DIR}/.demo-environment"; then
    echo "ERROR: falta el marcador .demo-environment. Restauración cancelada." >&2
    exit 3
fi

for command in docker sha256sum awk sed date find; do
    command -v "${command}" >/dev/null 2>&1 || { echo "ERROR: falta el comando ${command}." >&2; exit 4; }
done

DOCKER=(docker)
if ! docker info >/dev/null 2>&1; then
    if command -v sudo >/dev/null 2>&1 && sudo -n docker info >/dev/null 2>&1; then
        DOCKER=(sudo -n docker)
    else
        echo "ERROR: el usuario actual no puede acceder a Docker directamente ni mediante sudo no interactivo." >&2
        exit 10
    fi
fi

[[ -f "${ROOT_DIR}/.env" ]] || { echo "ERROR: no existe .env." >&2; exit 5; }
[[ -s "${SNAPSHOT_FILE}" ]] || { echo "ERROR: no existe el snapshot ${SNAPSHOT_FILE}." >&2; exit 6; }
[[ -s "${CHECKSUM_FILE}" ]] || { echo "ERROR: no existe el checksum ${CHECKSUM_FILE}." >&2; exit 7; }

read_env_value() {
    local key="$1"
    sed -n "s/^${key}=//p" "${ROOT_DIR}/.env" | tail -n 1 | sed 's/^"//;s/"$//'
}

DB_DATABASE="$(read_env_value DB_DATABASE)"
DB_USERNAME="$(read_env_value DB_USERNAME)"

[[ -n "${DB_DATABASE}" && -n "${DB_USERNAME}" ]] || { echo "ERROR: DB_DATABASE o DB_USERNAME no están configurados." >&2; exit 8; }

EXPECTED_CHECKSUM="$(awk '{print $1}' "${CHECKSUM_FILE}")"
ACTUAL_CHECKSUM="$(sha256sum "${SNAPSHOT_FILE}" | awk '{print $1}')"
[[ "${EXPECTED_CHECKSUM}" == "${ACTUAL_CHECKSUM}" ]] || { echo "ERROR: el snapshot no coincide con su checksum." >&2; exit 9; }

mkdir -p "${BACKUP_DIR}"

bring_application_up() {
    "${DOCKER[@]}" compose exec -T app php artisan up >/dev/null 2>&1 || true
}
trap bring_application_up EXIT

echo "[1/7] Iniciando servicios necesarios..."
"${DOCKER[@]}" compose up -d postgres redis app web

echo "[2/7] Creando respaldo previo en ${PRE_RESTORE_BACKUP}..."
"${DOCKER[@]}" compose exec -T postgres pg_dump \
    --username="${DB_USERNAME}" \
    --dbname="${DB_DATABASE}" \
    --format=custom \
    --no-owner \
    --no-privileges > "${PRE_RESTORE_BACKUP}"

echo "[3/7] Activando mantenimiento..."
"${DOCKER[@]}" compose exec -T app php artisan down --retry=15 || true

echo "[4/7] Restaurando línea base demostrativa..."
"${DOCKER[@]}" compose exec -T postgres pg_restore \
    --username="${DB_USERNAME}" \
    --dbname="${DB_DATABASE}" \
    --clean \
    --if-exists \
    --no-owner \
    --no-privileges < "${SNAPSHOT_FILE}"

echo "[5/7] Aplicando migraciones posteriores y limpiando cachés..."
"${DOCKER[@]}" compose exec -T app php artisan migrate --force
"${DOCKER[@]}" compose exec -T app php artisan optimize:clear
"${DOCKER[@]}" compose exec -T app php artisan storage:link --force >/dev/null

echo "[6/7] Reactivando aplicación..."
"${DOCKER[@]}" compose exec -T app php artisan up

echo "[7/7] Verificando datos restaurados..."
COUNTS="$("${DOCKER[@]}" compose exec -T postgres psql --username="${DB_USERNAME}" --dbname="${DB_DATABASE}" --tuples-only --no-align --command="SELECT 'products=' || count(*) FROM products UNION ALL SELECT 'categories=' || count(*) FROM categories UNION ALL SELECT 'users=' || count(*) FROM users;")"
printf '%s\n' "${COUNTS}"
"${DOCKER[@]}" compose exec -T app php artisan migrate:status >/dev/null

trap - EXIT
find "${BACKUP_DIR}" -maxdepth 1 -type f -name 'before-demo-rebuild-*.dump' -mtime +14 -delete
echo "Restauración completada correctamente. Respaldo previo: ${PRE_RESTORE_BACKUP}"

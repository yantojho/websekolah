#!/usr/bin/env bash
#
# Deploy sederhana dari GitHub ke VPS (Opsi A).
# Jalankan di server, di folder project:
#
#   bash deploy.sh                  # tarik kode terbaru + bangun cache
#   bash deploy.sh --composer       # sekaligus composer install
#   bash deploy.sh --migrate        # sekaligus migrate (BACKUP DATABASE DULU!)
#   bash deploy.sh --composer --migrate
#   bash deploy.sh --branch=main    # ganti branch
#   bash deploy.sh --force          # lanjut walau ada perubahan lokal di server
#
# PHP: otomatis memakai PHP 8.3+ (Laravel 13 butuh 8.3). Bisa dipaksa dengan env:
#   PHP_BIN=/www/server/php/84/bin/php bash deploy.sh
#
# Syarat di server: git, php 8.3+, composer (jika pakai --composer), .env sudah ada.
#
set -euo pipefail

BRANCH="${DEPLOY_BRANCH:-main}"
RUN_COMPOSER=false
RUN_MIGRATIONS=false
FORCE=false
PHP_BIN="${PHP_BIN:-}"

for arg in "$@"; do
  case "$arg" in
    --composer) RUN_COMPOSER=true ;;
    --migrate)  RUN_MIGRATIONS=true ;;
    --force)    FORCE=true ;;
    --branch=*) BRANCH="${arg#*=}" ;;
    -h|--help)
      cat <<'HELP'
Deploy dari GitHub ke VPS.
  bash deploy.sh                  tarik kode terbaru + bangun cache
  bash deploy.sh --composer       sekaligus composer install
  bash deploy.sh --migrate        sekaligus migrate (BACKUP DATABASE DULU!)
  bash deploy.sh --composer --migrate
  bash deploy.sh --branch=main    ganti branch
  bash deploy.sh --force          lanjut walau ada perubahan lokal di server
  PHP_BIN=/path/php bash deploy.sh  paksa binary PHP tertentu
HELP
      exit 0 ;;
    *) echo "Opsi tidak dikenal: $arg (gunakan --help)" >&2; exit 1 ;;
  esac
done

cd "$(dirname "$0")"

php_ok() {
  [ -n "${1:-}" ] && [ -x "$1" ] && "$1" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' >/dev/null 2>&1
}

# Pilih PHP 8.3+: PHP_BIN -> php di PATH -> kandidat lain (mis. panel hosting).
if ! php_ok "$PHP_BIN"; then
  PHP_BIN="$(command -v php || true)"
fi

if ! php_ok "$PHP_BIN"; then
  for candidate in /www/server/php/*/bin/php /usr/local/php*/bin/php /opt/php*/bin/php; do
    if php_ok "$candidate"; then
      PHP_BIN="$candidate"
      break
    fi
  done
fi

if ! php_ok "$PHP_BIN"; then
  echo "ERROR: PHP 8.3+ tidak ditemukan." >&2
  echo "Set manual, contoh: PHP_BIN=/www/server/php/84/bin/php bash deploy.sh" >&2
  exit 1
fi

echo "==> Deploy branch '$BRANCH' di $(pwd)"
echo "==> PHP: $("$PHP_BIN" -v | head -n 1)"

if [ ! -d .git ]; then
  echo "ERROR: folder ini bukan repo git." >&2
  exit 1
fi

if [ ! -f .env ]; then
  echo "ERROR: .env tidak ditemukan. Deploy dibatalkan." >&2
  exit 1
fi

# Folder project bisa milik user web (mis. www) walau script dijalankan sebagai root.
git config --global --add safe.directory "$(pwd)" >/dev/null 2>&1 || true

# Jangan menimpa perubahan yang dibuat langsung di server.
if [ "$FORCE" != true ] && [ -n "$(git status --porcelain --untracked-files=no)" ]; then
  echo "PERINGATAN: ada file ter-track yang berubah di server dan belum di-commit:" >&2
  git status --short --untracked-files=no >&2
  echo "Deploy dibatalkan agar perubahan itu tidak hilang." >&2
  echo "Simpan/periksa dulu, atau jalankan ulang dengan --force." >&2
  exit 1
fi

# Mode maintenance; situs selalu dinyalakan lagi walau deploy gagal.
"$PHP_BIN" artisan down --retry=60 || true
trap '"$PHP_BIN" artisan up || true' EXIT

echo "==> Ambil kode terbaru dari GitHub"
git fetch origin "$BRANCH"
git checkout "$BRANCH"
git pull --ff-only origin "$BRANCH"

if [ "$RUN_COMPOSER" = true ]; then
  COMPOSER_BIN="$(command -v composer || true)"
  if [ -z "$COMPOSER_BIN" ]; then
    echo "ERROR: composer tidak ditemukan." >&2
    exit 1
  fi
  echo "==> composer install (memakai PHP $("$PHP_BIN" -r 'echo PHP_VERSION;'))"
  "$PHP_BIN" "$COMPOSER_BIN" install --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

if [ "$RUN_MIGRATIONS" = true ]; then
  echo "PERINGATAN: migrate akan mengubah struktur database." >&2
  echo "Pastikan backup database sudah dibuat!" >&2
  sleep 3
  "$PHP_BIN" artisan migrate --force
fi

echo "==> Bangun cache"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache
"$PHP_BIN" artisan storage:link || true
"$PHP_BIN" artisan queue:restart || true

# Jika dijalankan sebagai root pada folder milik user web, kembalikan kepemilikannya.
if [ "$(id -u)" = "0" ]; then
  OWNER="$(stat -c '%U:%G' . 2>/dev/null || true)"
  if [ -n "$OWNER" ] && [ "$OWNER" != "root:root" ]; then
    chown -R "$OWNER" storage bootstrap/cache || true
  fi
fi
chmod -R ug+rwx storage bootstrap/cache || true

"$PHP_BIN" artisan up
echo "==> Selesai. Website sudah aktif kembali."

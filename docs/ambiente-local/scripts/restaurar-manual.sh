#!/usr/bin/env bash
# Restaura um backup do UpdraftPlus sem usar o plugin (plano B).
# Coloque os arquivos do backup (…-db.gz, …-plugins.zip, …-themes.zip,
# …-uploads*.zip, …-others.zip) na pasta de backups (BACKUP_PATH, por padrão
# ~/hbv-local-backups) e rode: ./scripts/restaurar-manual.sh
set -euo pipefail
cd "$(dirname "$0")/.."
set -a; source .env; set +a
DIR="${BACKUP_PATH:-$HOME/hbv-local-backups}"  # mapeada em /backups nos contêineres

DB=$(ls "$DIR"/*-db.gz 2>/dev/null | head -1 || true)
[ -n "$DB" ] || { echo "Nenhum arquivo *-db.gz em $DIR" >&2; exit 1; }

echo "Importando o banco: $(basename "$DB")"
gunzip -c "$DB" | docker compose exec -T db sh -c 'exec mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'

for Z in "$DIR"/*-plugins.zip "$DIR"/*-themes.zip "$DIR"/*-uploads*.zip "$DIR"/*-others.zip; do
  [ -f "$Z" ] || continue
  echo "Extraindo $(basename "$Z")"
  docker compose run --rm -T --no-deps --entrypoint sh wpcli -c \
    "unzip -o -q '/backups/$(basename "$Z")' -d /var/www/html/wp-content"
done

./scripts/pos-restauracao.sh

#!/usr/bin/env bash
# Rodar SEMPRE depois de restaurar um backup da produção (pelo plugin ou pelo
# restaurar-manual.sh). Troca as URLs, impede que o UpdraftPlus local grave no
# Google Drive da produção e desliga o que só faz sentido no servidor.
set -euo pipefail
cd "$(dirname "$0")/.."
set -a; source .env; set +a
URL="http://localhost:${WP_PORT:-8088}"
WP=./scripts/wp.sh

echo "1/5 Trocando as URLs da produção por $URL"
for OLD in https://www.historiadeboaviagem.com.br http://www.historiadeboaviagem.com.br \
           https://historiadeboaviagem.com.br http://historiadeboaviagem.com.br; do
  $WP search-replace "$OLD" "$URL" --all-tables-with-prefix --skip-columns=guid --precise --report-changed-only
done

echo "2/5 Desligando o UpdraftPlus local (sem agendamento e sem Google Drive)"
$WP option update updraft_interval manual
$WP option update updraft_interval_database manual
$WP option delete updraft_googledrive >/dev/null 2>&1 || true
$WP option update updraft_service '[]' --format=json

echo "3/5 Desativando plugins que só funcionam no servidor ou atrapalham localmente"
for P in imunify-security sqlite-object-cache wp-optimize maintenance; do
  $WP plugin deactivate "$P" >/dev/null 2>&1 && echo "  - $P desativado" || true
done
docker compose exec -T wordpress sh -c 'rm -f /var/www/html/wp-content/object-cache.php /var/www/html/wp-content/advanced-cache.php /var/www/html/wp-content/.ht.object-cache*'

echo "4/5 Bloqueando indexação e regenerando links permanentes"
$WP option update blog_public 0
$WP rewrite flush --hard
$WP cache flush >/dev/null 2>&1 || true

echo "5/5 Resumo"
$WP option get home
$WP theme list --status=active --fields=name,version
echo "Posts publicados: $($WP post list --post_type=post --post_status=publish --format=count)"
echo "Pronto: $URL (entre com o seu usuário da produção)."

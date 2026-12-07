#!/usr/bin/env bash
# Sobe o ambiente local e instala um WordPress vazio com o UpdraftPlus,
# pronto para receber o backup da produção. Pode ser repetido sem estragar nada.
set -euo pipefail
cd "$(dirname "$0")/.."

if [ ! -f .env ]; then
  gen() { openssl rand -base64 24 | tr -dc 'A-Za-z0-9' | head -c 24; }
  sed -e "s/^DB_PASSWORD=.*/DB_PASSWORD=$(gen)/" \
      -e "s/^DB_ROOT_PASSWORD=.*/DB_ROOT_PASSWORD=$(gen)/" \
      -e "s/^WP_ADMIN_PASSWORD=.*/WP_ADMIN_PASSWORD=$(gen)/" \
      .env.example > .env
  chmod 600 .env
  echo "Criado .env com senhas aleatórias."
fi
set -a; source .env; set +a
URL="http://localhost:${WP_PORT:-8088}"
mkdir -p "${BACKUP_PATH:-$HOME/hbv-local-backups}"

if [ ! -d "${THEME_PATH:-../../themes/hbv-memoria}" ]; then
  echo "Tema não encontrado em ${THEME_PATH:-../../themes/hbv-memoria}. Ajuste THEME_PATH no .env." >&2
  exit 1
fi

docker compose up -d

echo -n "Aguardando o WordPress preparar os arquivos"
for i in $(seq 1 60); do
  if docker compose exec -T wordpress test -f /var/www/html/wp-config.php 2>/dev/null; then echo " ok"; break; fi
  echo -n "."; sleep 2
  [ "$i" = 60 ] && { echo; echo "Tempo esgotado. Veja: docker compose logs wordpress" >&2; exit 1; }
done

WP=./scripts/wp.sh

if $WP core is-installed 2>/dev/null; then
  echo "WordPress já instalado em $URL."
else
  $WP core install --url="$URL" --title="HBV local" \
    --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" --skip-email
  $WP language core install pt_BR --activate
  $WP option update timezone_string America/Fortaleza
  $WP option update blog_public 0
  $WP rewrite structure '/%postname%/' --hard
  $WP plugin install updraftplus --activate
  $WP theme activate hbv-memoria || echo "Aviso: não foi possível ativar o tema hbv-memoria."
fi

cat <<EOF

Pronto.
  Site:        $URL
  Painel:      $URL/wp-admin  (usuário e senha em WP_ADMIN_USER / WP_ADMIN_PASSWORD no .env)
  phpMyAdmin:  http://localhost:${PMA_PORT:-8089}
  WP-CLI:      ./scripts/wp.sh <comando>

Para restaurar o backup da produção, veja o README.md.
EOF

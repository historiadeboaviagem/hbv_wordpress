# HBV local — ambiente de desenvolvimento do História de Boa Viagem

WordPress local em Docker no WSL, com as mesmas versões da produção (Hotel da Web):
WordPress 7.1.4, PHP 8.3, MySQL 8.0. O tema e o plugin deste repositório são montados
em `wp-content/themes/hbv-memoria` e `wp-content/plugins/hbv-core`: editou no repositório, recarregou a página.

| Serviço | Endereço |
|---|---|
| Site | http://localhost:8088 |
| Painel | http://localhost:8088/wp-admin |
| phpMyAdmin | http://localhost:8089 |
| WP-CLI | `./scripts/wp.sh <comando>` |

Os comandos abaixo rodam nesta pasta (`docs/ambiente-local/`), no WSL. Instalação: [`INSTALACAO.md`](INSTALACAO.md).

Senhas: no `.env` (gerado pelo `instalar.sh`, fora do git). Antes da restauração, o login é
`WP_ADMIN_USER` / `WP_ADMIN_PASSWORD`; depois, valem os usuários da produção.

## Comandos

```bash
./scripts/instalar.sh          # sobe tudo e instala o WordPress vazio com UpdraftPlus (idempotente)
docker compose stop            # para os contêineres (dados preservados)
docker compose up -d           # sobe de novo
./scripts/wp.sh plugin list    # qualquer comando do WP-CLI
docker compose down -v         # APAGA banco e arquivos do WordPress (o tema no repositório fica)
```

## Restaurar o backup da produção

### Caminho 1: pelo UpdraftPlus (no painel local)

1. Baixe do Google Drive (pasta `UpdraftPlus`) todos os arquivos de UM backup: `…-db.gz`,
   `…-plugins.zip`, `…-themes.zip`, `…-uploads*.zip` e `…-others.zip`.
2. Painel local > Configurações > UpdraftPlus Backups > Backups existentes >
   "Enviar arquivos de backup". Envie todos.
3. Clique em Restaurar e marque todos os componentes.
4. Ao terminar, rode **sempre**: `./scripts/pos-restauracao.sh`

### Caminho 2: sem o plugin (plano B)

1. Copie os mesmos arquivos para a pasta de backups (`BACKUP_PATH`, por padrão `~/hbv-local-backups`).
2. Rode `./scripts/restaurar-manual.sh` (importa o banco, extrai os zips e já roda o
   `pos-restauracao.sh`).

### O que o `pos-restauracao.sh` faz

- Troca `https://www.historiadeboaviagem.com.br` (e variações) por `http://localhost:8088`.
- Desliga o agendamento do UpdraftPlus e remove a conexão com o Google Drive **na cópia local**,
  para ela nunca gravar backups na pasta da produção.
- Desativa plugins que só servem no servidor (Imunify, SQLite Object Cache, WP-Optimize,
  Maintenance) e apaga os drop-ins de cache.
- Bloqueia indexação e regenera os links permanentes.

## Proteções deste ambiente

- `WP_HOME` e `WP_SITEURL` fixos em `http://localhost:8088`: o site local não redireciona
  para a produção, mesmo antes da troca de URLs.
- `DISABLE_WP_CRON`: nenhuma rotina agendada roda aqui (backups, e-mails, publicações).
- Portas abertas só em `127.0.0.1`.
- Backups ficam fora do repositório e o `.env` fora do git: o banco restaurado tem dados de usuários (LGPD).
- Agentes de IA não leem nem mostram o `.env` desta pasta; para o WP-CLI usam `./scripts/wp.sh`.

## Observação

Os limites de PHP imitam a produção (`php/hbv.ini`), exceto `max_execution_time`
(300 s aqui, 30 s lá). O `WP_DEBUG_LOG` grava em `wp-content/debug.log` dentro do contêiner:
`docker compose exec wordpress tail -f /var/www/html/wp-content/debug.log`.

## Detalhes técnicos do MySQL local

- O MySQL local roda sem TLS (`--skip-ssl`) e com senha `mysql_native_password`. O cliente
  MariaDB 11.8 do contêiner do WP-CLI exige TLS por padrão e recusa o certificado autoassinado
  do MySQL; o invólucro `php/bin/mysql-local` acrescenta `--skip-ssl` aos comandos `wp db`.
- Isso vale só para este ambiente. A produção continua como está.

## Histórico

- 11/11/2026: restaurado o backup UpdraftPlus de 10/11/2026 22:40 (3.006 posts, 6 páginas,
  6.321 mídias, 858 MB em uploads). 32.108 pingbacks e 2 trackbacks vieram junto, como na produção.

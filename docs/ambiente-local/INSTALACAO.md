# Ambiente local: instalação

Só para quem altera o código. Quem cuida apenas do conteúdo não precisa dele.

## Pré-requisitos (versões conferidas em 2026-12-07)

| Onde | Ferramenta |
|---|---|
| WSL | Ubuntu 22.04; Docker 29.2; Docker Compose 5.0; Git 2.34; pre-commit 4.5; gitleaks 8.30; PHP 7.4 (CLI); Node 22 |
| Windows | Git 2.53; GitHub CLI 2.106; PHP 8.3; Node 24 |

O PHP 7.4 é a versão mínima do projeto.

## Passos

1. No WSL, clonar este repositório e entrar em `docs/ambiente-local/`.
2. Rodar `./scripts/instalar.sh`: cria o `.env` desta pasta com senhas aleatórias e sobe os contêineres.
3. Site em http://localhost:8088; WP-CLI com `./scripts/wp.sh <comando>`.

## Quem já tem um `hbv-local` em outra pasta

O projeto do Docker Compose se chama `hbv` nos dois, então os volumes (banco e arquivos) são os mesmos. Antes de subir por esta pasta, copie o `.env` antigo para cá (as senhas precisam ser as do banco existente), ajuste `THEME_PATH` e `PLUGIN_PATH` para os valores do `.env.example` e defina `BACKUP_PATH` com a pasta dos backups antigos. Não rode `docker compose down -v`. Este caminho **não foi testado**.

## Verificação do código

No Windows, preparar com [`../desenvolvimento/preparar-windows.md`](../desenvolvimento/preparar-windows.md). No WSL com despachante de hooks próprio: `git config regras.preCommit true` e `pre-commit run --all-files`; num clone em `/mnt/`, antes:

```bash
export GIT_CONFIG_COUNT=2 GIT_CONFIG_KEY_0=core.autocrlf GIT_CONFIG_VALUE_0=true GIT_CONFIG_KEY_1=core.filemode GIT_CONFIG_VALUE_1=false
```

## Limites conhecidos

- O `README.md` e os scripts de restauração são da hospedagem anterior (backups do UpdraftPlus). Os backups atuais (`.sql.gz` e `.tar.gz`) **não** foram testados com eles.

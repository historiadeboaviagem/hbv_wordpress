# Instruções para agentes de IA (hbv_wordpress)

Fonte única das regras deste repositório. Valem igualmente para qualquer pessoa e qualquer agente (Claude Code, OpenAI Codex ou ChatGPT, Cursor, Google Antigravity ou outro). `.claude/CLAUDE.md`, `GEMINI.md` e `.agents/rules/` só apontam para cá; não duplique regras neles.

Agentes e skills: `.claude/` (Claude Code), `.codex/` (agentes e regras do Codex) e `.agents/` (agentes e regras do Antigravity, e as skills usadas por ele e pelo Codex). Os agentes são apontamentos para os guias abaixo, e as duas pastas de skills são cópias iguais.

Código próprio do site historiadeboaviagem.com.br: o plugin `hbv-core` e o tema `hbv-memoria`, na estrutura de pastas do WordPress. Repositório **público**.

## Guias por tarefa

| Tarefa | Onde |
|---|---|
| Alterar o plugin ou o tema, abrir pull request, conferir páginas | [`docs/desenvolvimento/codigo-e-qualidade.md`](docs/desenvolvimento/codigo-e-qualidade.md) |
| Subir o WordPress local | [`docs/ambiente-local/`](docs/ambiente-local/README.md) |
| Fazer merge, ou agir se o site cair depois dele | `hospedagem/pr-e-merge.md`, no `hbv-operacao` |

## Verificação
Não há suíte de testes automatizados.
- `pre-commit run --all-files` e `pre-commit run --all-files --hook-stage pre-push` (sintaxe do PHP e do JavaScript).
- Segredos: o hook do `gitleaks` só olha o que está no *stage*. Para o histórico inteiro, `gitleaks git .`.
- Computador ou clone novo: preparar com [`docs/desenvolvimento/preparar-windows.md`](docs/desenvolvimento/preparar-windows.md). Sem isso, os hooks não rodam.
- Mudança no tema ou no plugin: conferir no WordPress local (`docs/ambiente-local/`), com `wp-content/debug.log` (caminho do WordPress em execução, não do repositório).

## Versões
- Mínimas: cabeçalhos de `themes/hbv-memoria/style.css` e `plugins/hbv-core/hbv-core.php` (WordPress 6.4, PHP 7.4).
- Ambiente local: `docs/ambiente-local/` (WordPress 7.1.4, PHP 8.3, MySQL 8.0). Nunca leia nem mostre o `.env` dessa pasta; use `./scripts/wp.sh`.
- Versão de cada componente: o cabeçalho acima, mais `HBV_VERSION` (`functions.php`) e `HBV_CORE_VERSION` (`hbv-core.php`).

## Armadilhas
- A raiz do repositório vai para `wp-content/` do site (`public_html/wp-content/`). **Não criar na raiz arquivo nem pasta que exista em `wp-content/` numa instalação do WordPress**: `index.php`, `uploads/`, `upgrade/`, `languages/`, `mu-plugins/`, `.htaccess`, `object-cache.php`, `advanced-cache.php`, `debug.log`. Também não colocar aqui nada do núcleo (`wp-admin/`, `wp-includes/`, `wp-config.php`).
- Pasta nova fora de `plugins/hbv-core/` e `themes/hbv-memoria/` precisa de um `.htaccess` com `Require all denied`, porque a raiz inteira é copiada para `wp-content/`.
- CSS e JavaScript usam `hbv_asset_version()` (tema) ou `hbv_core_asset_version()` (plugin) como versão no `wp_enqueue_*`: com número fixo o navegador fica com o arquivo antigo por dias. O `pre-commit` confere.
- Tudo em `wp-content/` que não esteja versionado nem no `.gitignore` é apagado pelo deploy.
- O tema chama funções do plugin: mudar a assinatura quebra o tema. Sem o plugin, `inc/compat-fallbacks.php` só substitui `hbv_post_type_defs()`, `hbv_cpts()`, `hbv_fields_for()` e `hbv_month_names()`. Qualquer outra, como `hbv_seed_terms()`, só pode ser chamada com guarda (`function_exists` ou `hbv_core_active()`).
- A pasta do tema é `hbv-memoria`: renomear desativa o tema nos sites e perde os ajustes do Personalizador.

## Fluxo
- **Nenhum commit direto na `main`:** toda mudança sai de uma branch curta a partir da `main` e volta exclusivamente por PR no repositório remoto.
- **Sincronizar antes de commitar:** antes de qualquer commit, executar `git fetch origin --prune` e garantir que a branch está atualizada com `origin/main`, com rebase ou merge se estiver atrás (também verificado pelo hook `sincronizar-remoto` no `pre-commit`).
- **Limpeza pós-merge:** a branch incorporada é excluída automaticamente, no remoto (opção do repositório no GitHub, ou `gh pr merge --delete-branch`) e no computador (hook `post-merge`, no `git pull` da `main`). Se ficar alguma, apague.
- Não há branch de ambiente: o deploy automático da Hostinger está configurado e sai da `main`. O site que o recebe é a produção (historiadeboaviagem.com.br): todo merge na `main` é publicação. **Antes de qualquer merge, leia e siga `hospedagem/pr-e-merge.md` no `hbv-operacao`**; sem acesso a ele, não faça o merge.
- Mudança de campo, tipo, taxonomia ou shortcode também atualiza `editorial/modelo-de-conteudo.md` no `hbv-operacao`.

## Operação (conteúdo e hospedagem)

- Regras editoriais, hospedagem, acesso ao servidor, perfis, pendências e decisões ficam no repositório **privado** `historiadeboaviagem/hbv-operacao`, clonado ao lado deste (`../hbv-operacao`). Leia o `AGENTS.md` dele antes de qualquer tarefa que envolva conteúdo, SSH, WP-CLI no site, DNS, deploy ou backup.
- Sem acesso ou sem o clone, **avise e pergunte**; não recrie essas informações aqui.
- Neste repositório (público) não entram caminhos do servidor, IPs, contas, e-mails, vencimentos nem falhas de segurança abertas.
- Nada no site ou na hospedagem é alterado sem pedido explícito para aquela alteração, e com cópia antes.

## Idioma

Responda em português do Brasil.

# Código e qualidade

Guia para quem cuida do código e da qualidade, pessoa ou agente. Antes de tudo, leia o [`AGENTS.md`](../../AGENTS.md) e os arquivos que vai alterar. O código vence qualquer descrição. Referências: as skills `wp-plugin-development`, `wp-performance` e `wp-wpcli-and-ops` (em `.claude/skills/` e `.agents/skills/`). O tema é clássico.

## Pull request

1. `git fetch origin --prune`; branch curta a partir de `origin/main`. Nunca commit na `main`. Não inclua arquivos locais fora do Git.
2. Regras: prefixos `hbv_` e `hbv-`, text domain `hbv`; saída escapada, entrada sanitizada, nonce e capability; consultas com limite; assets com `hbv_asset_version()` ou `hbv_core_asset_version()`; não mudar assinatura usada pelo tema; sem terceiros (fontes, scripts, iframes).
3. Design: só tokens semânticos `--hbv-*`. Componente novo entra em `style.css`, `docs/hbv-memoria/design-system.html` e `DESIGN-SYSTEM.md`.
4. Mudança de campo, tipo, taxonomia ou shortcode: documente em `GUIA-DO-TEMPLATE.md` e `plugins/hbv-core/README.md`, e atualize `editorial/modelo-de-conteudo.md` no `hbv-operacao`.
5. Mudança visual: suba a versão (tema: `style.css` e `HBV_VERSION`; plugin: cabeçalho e `HBV_CORE_VERSION`) e registre no `CHANGELOG.md`.
6. Verifique: `php -l`, `pre-commit run --all-files` e o estágio `pre-push`, chaves do CSS, WordPress local e `wp-content/debug.log`. No Windows, `pre-commit` que sai com erro e sem mensagem costuma ser um executável que aponta para um Python removido: reinstale-o (por exemplo, `uv tool install pre-commit`) ou rode pelo WSL em `/mnt/d/dev/hbv_wordpress` com `GIT_CONFIG_COUNT=2 GIT_CONFIG_KEY_0=core.autocrlf GIT_CONFIG_VALUE_0=true GIT_CONFIG_KEY_1=core.filemode GIT_CONFIG_VALUE_1=false`.
7. PR com resumo, o que mudou e como testar. **Merge publica no site**: só com autorização de quem decide a parte técnica, para aquele PR. Se o pedido puder se referir a outro PR, pergunte.

## Depois de um merge autorizado

Siga `hospedagem/pr-e-merge.md`, no `hbv-operacao`, antes e depois do merge. Apague a branch (remota e local), confira que o deploy chegou (versão no servidor), abra a página inicial e as páginas afetadas e procure erro fatal.

## Conferência visual

Tema claro e escuro, largura de celular e 320 px: sem rolagem horizontal, um `h1`, foco visível, alvos de 44 px, contraste, citações e seções corretas. Diga o que viu; se não tiver navegador disponível, diga que não conferiu o visual.

## Pendências de código conhecidas (5 de dezembro de 2026; confira se ainda valem)

- Salvar uma obra com várias edições iguala todas as linhas (ver `editorial/obras-e-autores.md` no `hbv-operacao`). Não começar sem a proposta aprovada.
- Aspas repetidas no bloco de citação.

## Regras aprendidas

- 5 de dezembro de 2026: o sumário "Neste artigo" não deve listar títulos de janelas do tema (corrigido no tema 1.6.1).

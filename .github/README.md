# História de Boa Viagem: WordPress

Código próprio do site historiadeboaviagem.com.br. A raiz do repositório corresponde à pasta `wp-content/` de uma instalação do WordPress. Reúne os antigos repositórios `hbv-core` e `wp_theme_hbv`, com o histórico de commits.

| Pasta | Conteúdo |
|---|---|
| `plugins/hbv-core/` | plugin com o modelo de conteúdo do acervo ([README](../plugins/hbv-core/README.md)) |
| `themes/hbv-memoria/` | tema do site ([histórico](../themes/hbv-memoria/CHANGELOG.md)) |
| `docs/hbv-core/`, `docs/hbv-memoria/` | documentação de cada um |
| `tools/migracao/` | scripts da migração do conteúdo |

O núcleo do WordPress, os `uploads`, o `wp-config.php` e os plugins de terceiros não entram aqui.

## Rodar localmente
O ambiente `hbv-local` (Docker no WSL, fora deste repositório) monta as pastas `plugins/hbv-core/` e `themes/hbv-memoria/` deste repositório. Com este repositório clonado em `../hbv_wp`, são os caminhos `THEME_PATH` e `PLUGIN_PATH` dele. Depois, `docker compose up -d` e http://localhost:8088.

## Verificar
```bash
pre-commit run --all-files
pre-commit run --all-files --hook-stage pre-push
gitleaks git .    # segredos no histórico inteiro; o hook de commit só olha o que está no stage
```
Não há testes automatizados: mudança de comportamento se confere no WordPress local, olhando o `wp-content/debug.log`.

## Implantar
O deploy automático por Git da Hostinger está configurado corretamente: o que entra na `main` é implantado em `wp-content/`, resultando em `wp-content/plugins/hbv-core/` e `wp-content/themes/hbv-memoria/`. O site que recebe o deploy deve receber o DNS e passar a ser o ambiente de produção; a partir daí, todo merge na `main` publica em produção.

Como a raiz do repositório vai para `wp-content/`, não há na raiz nenhum arquivo ou pasta que exista nessa pasta numa instalação do WordPress (`index.php`, `uploads/`, `upgrade/`, `languages/`, `mu-plugins/`, `.htaccess`, `object-cache.php`, `advanced-cache.php`, `debug.log`). `.github/`, `.claude/`, `.agents/`, `.impeccable/`, `docs/` e `tools/` têm um `.htaccess` que nega o acesso.

## Fluxo de trabalho
A `main` é a branch de integração e não aceita commits diretos: todo trabalho sai de uma branch curta e entra exclusivamente por PR no repositório remoto. Antes de commitar, sincronize local e remoto (`git fetch origin --prune` e mantenha a branch atualizada com `origin/main`). Toda branch mergeada com sucesso deve ser removida do remoto e do local. Não há branches de ambiente: o deploy sai da própria `main`.

## Licença
GPL 2.0 ou posterior ([LICENSE](../LICENSE)).

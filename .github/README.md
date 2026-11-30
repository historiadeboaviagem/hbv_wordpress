# História de Boa Viagem: WordPress

Código próprio do site historiadeboaviagem.com.br, com a estrutura de pastas do WordPress. Reúne os antigos repositórios `hbv-core` e `wp_theme_hbv`, com o histórico de commits.

| Pasta | Conteúdo |
|---|---|
| `wp-content/plugins/hbv-core/` | plugin com o modelo de conteúdo do acervo ([README](../wp-content/plugins/hbv-core/README.md)) |
| `wp-content/themes/hbv-memoria/` | tema do site ([histórico](../wp-content/themes/hbv-memoria/CHANGELOG.md)) |
| `docs/hbv-core/`, `docs/hbv-memoria/` | documentação de cada um |
| `tools/migracao/` | scripts da migração do conteúdo |

O núcleo do WordPress, os `uploads`, o `wp-config.php` e os plugins de terceiros não entram aqui.

## Rodar localmente
O ambiente `hbv-local` (Docker no WSL, fora deste repositório) monta as duas pastas de `wp-content/`. Com este repositório clonado em `../hbv_wp`, são os caminhos `THEME_PATH` e `PLUGIN_PATH` dele. Depois, `docker compose up -d` e http://localhost:8088.

## Verificar
```bash
pre-commit run --all-files
pre-commit run --all-files --hook-stage pre-push
gitleaks git .    # segredos no histórico inteiro; o hook de commit só olha o que está no stage
```
Não há testes automatizados: mudança de comportamento se confere no WordPress local, olhando o `wp-content/debug.log`.

## Implantar
**O deploy ainda não foi testado. Não conecte este repositório a um site com conteúdo.**

A intenção é o deploy por Git da Hostinger, com destino em `public_html`. A documentação dela não diz se o deploy apaga o que não está no repositório. Antes do primeiro uso, o teste é numa instalação descartável, com backup (ver o [plano](../docs/superpowers/plans/2026-11-30-repositorio-unico.md), tarefa 6).

Como a raiz do repositório vai para a pasta do site, não há `.htaccess` nem outro arquivo na raiz que exista numa instalação do WordPress. `.github/`, `.claude/`, `docs/` e `tools/` têm um `.htaccess` que nega o acesso.

## Fluxo de trabalho
A `main` é a branch de integração: o trabalho sai de uma branch curta e volta por PR. Não há branches de ambiente enquanto o deploy não estiver configurado.

## Licença
GPL 2.0 ou posterior ([LICENSE](../LICENSE)).

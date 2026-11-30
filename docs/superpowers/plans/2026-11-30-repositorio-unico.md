# Repositório único do WordPress: plano de implementação

> **Nota de 30/11/2026:** este documento descreve a estrutura anterior (`wp-content/plugins/` e `wp-content/themes/` dentro do repositório, com destino em `public_html`). Desde a reorganização, `plugins/` e `themes/` ficam na raiz e o destino do deploy é `public_html/wp-content/`. Os caminhos abaixo são mantidos como registro histórico.

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Integrar o PR #1 do tema e reunir tema e plugin em `historiadeboaviagem/hbv_wordpress`, com a estrutura do WordPress.

**Architecture:** Primeiro a `main` entra na branch do PR #1 por merge, e os conflitos são resolvidos ali. Depois do merge do PR, cada repositório entra no novo por `git subtree add`, sem `--squash`. A reorganização vem em commits separados da importação.

**Tech Stack:** WordPress 7.1.4 e PHP 8.3 (`~/dev/hbv-local/README.md`), mínimo PHP 7.4 (`style.css`, `hbv-core.php`), Git 2.34.1, Docker Compose.

**Spec:** `docs/superpowers/specs/2026-11-30-repositorio-unico-design.md`

## Global Constraints
- Sem rebase nem reescrita de commit publicado. Os dois PRs entram com **merge commit**.
- Merge na `main` só com aprovação explícita do Renato (Tasks 2 e 5).
- Commits assinados, em Conventional Commits em português, com `git add` por caminho. Sem `--no-verify`.
- Nenhum arquivo na raiz do repositório novo que exista numa instalação do WordPress; **sem `.htaccess` na raiz**.
- Repositório público: nada de senha, dado pessoal ou dump. Não ler o `.env` do `hbv-local`, exceto as linhas `THEME_PATH` e `PLUGIN_PATH`.
- No `hbv-local`, nada de `docker compose down -v` nem de reinstalação: o banco restaurado fica.
- A migração (Tasks 3 a 5) não muda comportamento nem versão do tema ou do plugin.
- Não há suíte de testes. A verificação é a descrita em cada task; não criar framework de teste.

## Review Focus
1. Plugin `hbv-core` desativado com o tema novo: a home responde 200, sem erro fatal e sem cards de números (Task 2).
2. Sem as páginas `linha-do-tempo` ou `mapa`: a barra inferior omite o item, sem link quebrado (Task 2).
3. Tela de 320 px com os números reais do acervo: sem rolagem horizontal (Task 2).
4. Mês em `/datas-e-fatos/?hbv_mes=1`, com fatos sem dia e aniversários: continua igual à 1.2.1 depois da mesclagem (Task 2).
5. Celular sem JavaScript: o menu do topo some e o painel não abre (limitação declarada no PR). Esperado: as seções continuam alcançáveis pela página; se não, levar ao Renato antes do merge (Task 2).

---

### Task 1: Resolver os conflitos do PR #1

**Files** (em `~/dev/wp-theme-hbv`, branch `feature/tema-alternavel-barra-inferior-icones`):
- Modify: `functions.php`, `style.css`, `readme.txt`, `CHANGELOG.md`, `docs/GUIA-DO-TEMPLATE.md`, `docs/design-system.html`

**Interfaces:** Produces: o tema na versão `1.3.0`.

- [ ] **Step 1: Preparar.** Confirmar com `pgrep -c` e `git status -sb` que o clone está limpo e sem outra sessão trabalhando nele. Esse clone está com `regras.permitirMain=true`: remover com `git config --unset regras.permitirMain`. O clone está montado no `hbv-local`, então trocar de branch muda o site local.

```bash
cd ~/dev/wp-theme-hbv
git fetch origin
git switch feature/tema-alternavel-barra-inferior-icones
git merge --no-ff origin/main
```
Expected: conflito nos 6 arquivos acima, e em nenhum outro. Se a lista mudou, parar e rever o plano.

- [ ] **Step 2: Resolver, arquivo por arquivo**

| Arquivo | Resultado |
|---|---|
| `functions.php` | `HBV_VERSION` = `'1.3.0'`. Bloco da `main` (`inc/compat.php`), com `require_once HBV_DIR . '/inc/icons.php';` antes de `template-tags.php`. Sem os `require` de `post-types.php`, `taxonomies.php` e `meta.php` |
| `style.css` | `Description` da `main`; `Version: 1.3.0` |
| `readme.txt` | descrição da `main` (tipos vêm do plugin HBV Core) |
| `CHANGELOG.md` | cabeçalho da `main`; nova entrada `## [1.3.0] - <data do dia>` com o texto do PR, usando "Mudado" no lugar de "Alterado"; entradas 1.2.1 a 1.0.0 da `main`; sem o `1.0.0` duplicado do PR |
| `docs/GUIA-DO-TEMPLATE.md` | linha da `front-page.php`: "Home: hero com busca, cards de números do acervo, seções com ícone, sete momentos, fatos do mês, quem nasceu neste dia, biografias sorteadas, recentes e convite à colaboração". Tabela sem interrupção, com `card.php` (com ícone), `fato.php`, `aniversarios.php`, `tabbar.php` e `inc/icons.php`; a seção "Arquivo de um mês" fica depois dela |
| `docs/design-system.html` | as duas seções, a do mês e a do PR, cada uma com o próprio fechamento |

Nas docs, referências do PR à versão "1.1" ou "1.1.0" passam a 1.3. As que se referem à 1.1.0 da `main` (modelo no plugin) ficam.

- [ ] **Step 3: Verificar**

```bash
git grep -nE '^(<<<<<<<|=======$|>>>>>>>)'                      # sem saída
git grep -nE "inc/(post-types|taxonomies|meta)\.php" -- '*.php'  # sem saída
for f in $(git ls-files '*.php'); do php -l "$f" >/dev/null || echo "FALHA $f"; done   # PHP 7.4, sem FALHA
node --check assets/js/main.js
python3 -c "s=open('docs/design-system.html').read(); print(s.count('<section'), s.count('</section>'))"   # números iguais
git grep -nE "HBV_VERSION', '1\.3\.0'|^Version: 1\.3\.0"        # 2 linhas
git diff --stat origin/main    # só mudanças do PR
```
Também rodar `php -l` com o PHP 8.3 do contêiner `wordpress`.

- [ ] **Step 4: Commit** (merge commit, sem push ainda)

`git add` nos 6 arquivos e `git commit -m "chore: mescla a main no PR 1 e renumera o tema para 1.3.0"`. Conferir `git log -1 --format='%G?'` = `G`.

---

### Task 2: Testar no WordPress local e integrar o PR #1

**Interfaces:** Consumes: o merge da Task 1. Produces: `origin/main` do tema com o PR integrado.

- [ ] **Step 1: Fumaça.** Contar as linhas de `wp-content/debug.log` no contêiner antes. Pedir `/`, `/biografias/`, `/logradouros/`, `/datas-e-fatos/?hbv_mes=1`, `/linha-do-tempo/` e `/?s=boa` em `http://localhost:8088`.
Expected: todas 200 (uma página inexistente no banco local é anotada, não é falha); home com `hbv-tabbar`, `hbv-statcards` e `nasceram-title` quando há aniversariante no dia; nenhum `PHP Fatal`, `Warning` ou `Deprecated` novo com origem no tema.

- [ ] **Step 2: Sem o plugin.** `./scripts/wp.sh plugin deactivate hbv-core`, pedir a home, `./scripts/wp.sh plugin activate hbv-core`.
Expected: 200, sem fatal, sem `hbv-statcards`; no fim, plugin ativo.

- [ ] **Step 3: Navegador** (subagente `navegador`), em 1280 e 320 px, claro e escuro: a escolha de tema persiste ao recarregar; "Menu" abre, Esc e clique fora fecham e o foco volta; "Buscar" foca o campo; sem rolagem horizontal; a barra não cobre o rodapé; o mês de janeiro mostra fatos sem dia no início e as listas de aniversários. Conferir quais itens aparecem na barra conforme existam as páginas `linha-do-tempo` e `mapa`.

- [ ] **Step 4: Sem JavaScript**, em 320 px: registrar por onde se chega às seções.

- [ ] **Step 5: Push e PR.** `git push` da branch. Atualizar a descrição do PR #1 (versão 1.3.0, conflitos resolvidos, resultado dos testes, o que ficou sem testar). Falha que exija mudar o recurso do PR é levada ao Renato, não corrigida por conta própria.

- [ ] **Step 6: PARAR. Aprovação do Renato.** Entregar as capturas, o resultado dos passos 1 a 4 e os pontos que o PR deixa a decidir. Ele pode testar também na homologação.

- [ ] **Step 7: Merge e conferência**

```bash
gh pr merge 1 -R historiadeboaviagem/wp_theme_hbv --merge
git -C ~/dev/wp-theme-hbv switch main && git -C ~/dev/wp-theme-hbv pull --ff-only
for d in ~/dev/hbv-core ~/dev/wp-theme-hbv; do git -C $d fetch --prune origin; git -C $d branch -r --no-merged origin/main; done
```
Expected: o último comando sem nenhuma branch, nos dois. É o portão da migração.

---

### Task 3: Base do repositório novo

**Files** (em `~/dev/hbv_wp`):
- Create: `.gitignore`, `.github/README.md`, `.github/.htaccess`

- [ ] **Step 1:** `git init -b main` e `git remote add origin git@github.com:historiadeboaviagem/hbv_wordpress.git`. Confirmar que o remoto continua vazio (`git ls-remote origin` sem saída).
- [ ] **Step 2:** `.gitignore`:

```gitignore
wp-content/*
!wp-content/plugins/
wp-content/plugins/*
!wp-content/plugins/hbv-core/
!wp-content/themes/
wp-content/themes/*
!wp-content/themes/hbv-memoria/
wp-config.php
.env
*:Zone.Identifier
.DS_Store
node_modules/
vendor/
```
`.github/.htaccess`: a linha `Require all denied`. README: propósito, estrutura e aviso de que a migração está em andamento.

- [ ] **Step 3: Commit e envio direto à `main`** (aprovado na spec). Adicionar só os três arquivos; `docs/` fica para a Task 4.

```bash
git config regras.permitirMain true
git add .gitignore .github/README.md .github/.htaccess
git commit -m "chore: base do repositório"
git push -u origin main
git config --unset regras.permitirMain
```
Expected: `git config --get regras.permitirMain` vazio, mesmo se o push falhar; `git log -1 --format='%G?'` = `G`.

---

### Task 4: Importar e reorganizar

**Files:**
- Create: `wp-content/plugins/hbv-core/`, `wp-content/themes/hbv-memoria/`, `docs/hbv-core/`, `docs/hbv-memoria/`, `docs/.htaccess`, `tools/migracao/`, `tools/.htaccess`, `.pre-commit-config.yaml`, `LICENSE` (texto da GPL 2.0, a licença que os cabeçalhos já declaram), `.claude/CLAUDE.md`, `.claude/.htaccess`
- Modify: `.github/README.md` e os arquivos que citam `docs/` ou `tools/`

**Interfaces:** Consumes: `main` dos dois repositórios depois da Task 2.

- [ ] **Step 1: Importar**, numa branch `migracao`. Os remotos de origem ficam até o PR ser integrado: com eles, o `pre-push` reconhece os commits importados como já publicados.

```bash
git switch -c migracao
git remote add origem-core git@github.com:historiadeboaviagem/hbv-core.git
git remote add origem-tema git@github.com:historiadeboaviagem/wp_theme_hbv.git
git fetch --no-tags origem-core && git fetch --no-tags origem-tema
git subtree add --prefix=wp-content/plugins/hbv-core origem-core/main
git subtree add --prefix=wp-content/themes/hbv-memoria origem-tema/main
```

- [ ] **Step 2: Prova de igualdade.** Para cada par, `git rev-parse HEAD:<prefixo>` e `git rev-parse origem-…/main^{tree}` imprimem o mesmo identificador, e `git merge-base --is-ancestor origem-…/main HEAD` sai com 0. Guardar os quatro identificadores para o PR.

- [ ] **Step 3: Mover** com `git mv`: `docs/` do plugin para `docs/hbv-core/`, `docs/` do tema para `docs/hbv-memoria/`, `tools/migracao/` para `tools/migracao/`. Criar `docs/.htaccess` e `tools/.htaccess` com `Require all denied`. Commit: `refactor: move docs e tools para fora de wp-content`.

- [ ] **Step 4: Referências.** Listar com `git grep -nE '(docs|tools)/' -- wp-content docs/hbv-core docs/hbv-memoria tools` (fora `docs/superpowers`). Cada caminho passa a valer no repositório novo: comentários PHP, READMEs, `readme.txt`, links relativos em Markdown e o uso descrito em `extrair.sh`, `gerar_casos.py` e `exportar_revisao.php`. Este último deixa de estar dentro do plugin: a instrução precisa dizer como levá-lo ao contêiner para o `wp eval-file`. Entradas antigas dos `CHANGELOG.md` não mudam. Nos `.gitattributes` e `.gitignore` importados, tirar o que perdeu o alvo e garantir que `tools/migracao/.gitignore` continue valendo.
Expected: `git diff -U0 HEAD -- '*.php'` só altera linhas de comentário.

- [ ] **Step 5: Base do projeto** (`~/.claude/revisao/projeto-novo.md`). Rodar `~/.claude/revisao/git-hooks/instalar.sh ~/dev/hbv_wp`; deixar no pre-commit segredos, arquivos grandes, conflitos e `php -l`, sem hook que reformate o código importado. README: como rodar no `hbv-local`, verificar e implantar, e o fluxo de branches (`main` e PR; sem branch de ambiente até existir o deploy). `.claude/CLAUDE.md` curto: propósito, comandos de verificação, onde as versões estão fixadas e a armadilha dos arquivos na raiz, que vão para a pasta do site. `.claude/.htaccess` com `Require all denied`. Commitar também `docs/superpowers/`.

- [ ] **Step 6: Verificar**

```bash
for f in $(git ls-files '*.php'); do php -l "$f" >/dev/null || echo "FALHA $f"; done
node --check wp-content/themes/hbv-memoria/assets/js/main.js
for f in tools/migracao/*.py; do python3 -c "import ast,sys; ast.parse(open(sys.argv[1]).read())" $f; done
bash -n tools/migracao/extrair.sh
git ls-files | grep -vE '^(wp-content/(plugins/hbv-core|themes/hbv-memoria)/|docs/|tools/|\.github/|\.claude/)'
```
Expected: sem falhas; o último lista só `.gitignore`, `.pre-commit-config.yaml` e `LICENSE`. Acrescentar `.pre-commit-config.yaml` aos pontos a testar como acesso web na Task 6.

---

### Task 5: Validar no ambiente local e integrar a migração

**Files:** Modify (fora de repositório git): `~/dev/hbv-local/docker-compose.yml`, `scripts/instalar.sh`, `README.md`

- [ ] **Step 1:** Copiar os três arquivos para `*.bak`. Trocar o padrão de `THEME_PATH` para `../hbv_wp/wp-content/themes/hbv-memoria` e o de `PLUGIN_PATH` para `../hbv_wp/wp-content/plugins/hbv-core`; ajustar a checagem do tema no `instalar.sh` e o texto do README. Conferir só `grep -E '^(THEME|PLUGIN)_PATH=' .env`: se estiverem definidas, o Renato ajusta essas duas linhas.
- [ ] **Step 2:** `docker compose up -d`. `docker inspect hbv-wordpress-1` (só `.Mounts`) mostra as origens em `hbv_wp`. `theme list` e `plugin list` mostram `hbv-memoria` 1.3.0 e `hbv-core` 0.8.0 ativos. Repetir a fumaça do Step 1 da Task 2 e `./scripts/wp.sh help hbv migracao`.
- [ ] **Step 3:** Push da `migracao` e PR para a `main`, com o relato, os identificadores do Step 2 da Task 4 e o aviso **"integrar com merge commit; não usar squash nem rebase"**.
- [ ] **Step 4:** Revisão da branch inteira (subagente `revisor-pr`).
- [ ] **Step 5: PARAR. Aprovação do Renato.** Depois: `gh pr merge --merge`, `git switch main && git pull --ff-only`, repetir a prova de ancestralidade, remover `origem-core` e `origem-tema`, apagar os `*.bak` e gravar na memória do projeto a conferência da base e as pendências.

Pendências da conta dona, a informar no relato final: proteção da `main`; permitir só merge commit enquanto a migração não estiver integrada. Sem CI nesta etapa (fora do escopo), anotar como pendência do checklist.

---

### Task 6: Teste de deploy na Hostinger (depende de informação em aberto)

Começa quando houver uma instalação **descartável** na Hostinger, com backup. As ações no hPanel e a autorização do app no GitHub, logado como `historiadeboaviagem`, são do Renato.

- [ ] **Step 1:** Marcadores: um arquivo de conteúdo conhecido em `public_html/`, `wp-content/uploads/`, `wp-content/plugins/` e `wp-content/themes/`; guardar o `sha256` deles e do `.htaccess` do site.
- [ ] **Step 2:** Renato conecta o repositório (`main`, destino `public_html`) e dispara o primeiro deploy. Se o hPanel avisar que vai apagar ou exigir pasta vazia, **cancelar** e parar.
- [ ] **Step 3:** Conferir os `sha256` e o site no ar; tema e plugin aparecem no painel.
- [ ] **Step 4:** Numa branch e por PR, adicionar um arquivo de teste; implantar; depois removê-lo por outro PR e implantar de novo. Registrar se o arquivo some do servidor e reconferir os marcadores.
- [ ] **Step 5:** `curl -s -o /dev/null -w '%{http_code}'` em `/docs/superpowers/specs/2026-11-30-repositorio-unico-design.md`, `/tools/migracao/extrair.sh`, `/.github/README.md`, `/.claude/CLAUDE.md`, `/.git/HEAD`, `/.gitignore` e `/.pre-commit-config.yaml`.
Expected: nenhum 200. `LICENSE` pode ser público.
- [ ] **Step 6:** Registrar o resultado no README. Marcador alterado ou arquivo exposto: parar a implantação e voltar à spec. Tudo certo: o Renato, pela conta dona, arquiva os dois repositórios antigos.

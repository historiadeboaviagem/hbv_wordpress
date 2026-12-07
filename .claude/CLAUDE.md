# hbv_wordpress

Código próprio do site historiadeboaviagem.com.br: o plugin `hbv-core` e o tema `hbv-memoria`, na estrutura de pastas do WordPress. Repositório **público**.

## Verificação
Não há suíte de testes automatizados.
- `pre-commit run --all-files` e `pre-commit run --all-files --hook-stage pre-push` (sintaxe do PHP e do JavaScript).
- Segredos: o hook do `gitleaks` só olha o que está no *stage*. Para o histórico inteiro, `gitleaks git .`.
- Num clone novo, os hooks só rodam depois de `git config regras.preCommit true`.
- Mudança no tema ou no plugin: conferir no WordPress local (ver o README), com `wp-content/debug.log` (caminho do WordPress em execução, não do repositório).

## Versões
- Mínimas: cabeçalhos de `themes/hbv-memoria/style.css` e `plugins/hbv-core/hbv-core.php` (WordPress 6.4, PHP 7.4).
- Ambiente local: `docker-compose.yml` e `README.md` do `hbv-local` (WordPress 7.1.4, PHP 8.3, MySQL 8.0).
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
- **Sincronizar antes de commitar:** antes de qualquer commit, executar `git fetch origin --prune` e garantir que a branch está atualizada com `origin/main` (também verificado pelo hook `sincronizar-remoto` no `pre-commit`).
- **Limpeza pós-merge:** toda branch mergeada com sucesso na `main` deve ser removida automaticamente no remoto e apagada localmente (`git branch -d <branch>` após atualizar a `main`).
- Não há branch de ambiente: o deploy automático da Hostinger está configurado e sai da `main`. O site que o recebe é a produção (historiadeboaviagem.com.br): todo merge na `main` é publicação.

## Hospedagem
Vale para qualquer agente de IA, de qualquer fornecedor, em qualquer máquina.

**Onde fica**
- `docs/hospedagem/README.md`: procedimentos que podem ser públicos (versionado).
- Repositório **privado** `historiadeboaviagem/hbv-operacao`, clonado ao lado deste (`../hbv-operacao`): `perfis/<perfil>.md` (acessos, servidor, plano, calendário e pendências), `hospedagem/`, `ambiente-local/` e `decisoes/`. Ele não é implantado no site. Sem acesso ou sem o clone, **avise e pergunte**; não recrie os dados neste repositório.
- `docs/hospedagem/modelo-perfil.md`: modelo para criar um perfil que ainda não existe na máquina.

**Qual perfil**
- Há dois: `admin-tecnico` (código, servidor, deploy, banco) e `editor-chefe` (conteúdo e painel).
- O perfil da máquina está em `../hbv-operacao/perfil-ativo` (uma linha, só o nome). Se o arquivo não existir, **pergunte**; não deduza pelo usuário do sistema, pelo Git ou pelo nome da máquina.

**Quem decide o quê**
- Os dois perfis têm os mesmos poderes, com responsabilidades diferentes.
- **Conteúdo** (incluir, excluir, alterar): decide o `editor-chefe`. Num pedido de conteúdo vindo do `admin-tecnico` que envolva decisão editorial, diga isso e pergunte se deve ser repassado.
- **Parte técnica** (hospedagem, programação, estrutura do código, banco, deploy): decide o `admin-tecnico`. O mesmo vale no sentido inverso.

**Quando consultar**
- Antes de ler, atualizar o clone (`git -C ../hbv-operacao pull --ff-only`).
- Antes de qualquer tarefa que envolva hPanel, SSH, WP-CLI no site, DNS, certificado, deploy, backup, `.htaccess`, links permanentes, indexação ou queda do site: ler o README e o perfil ativo.
- O registro pode estar desatualizado: conferir no servidor ou no painel, em leitura, antes de agir sobre ele.

**Como gravar**
- Fato novo ou mudado: registrar na mesma tarefa, com a data. Específico vai para o perfil ativo, com commit e push no `hbv-operacao` (commit direto na `main` é aceito só nele, porque não publica nada); procedimento geral e não sensível vai para o README deste repositório, por branch e PR.
- **Editar só o perfil ativo.** O outro perfil só com pedido explícito para ele.
- Separar o que foi conferido do que foi apenas informado; o que não se sabe fica como "a levantar", sem supor.

**Nunca gravar**
- Em nenhum arquivo, nem nos privados: senha, chave, token, código de recuperação, conteúdo de `wp-config.php` ou `.env`, nome de pessoa ou de máquina como identificação de perfil.
- Neste repositório (público): caminhos do servidor, IPs, contas, e-mails, IDs de cliente, vencimentos e falhas de segurança abertas.

**Alterar a hospedagem**
- Consultar é livre. **Nada na hospedagem é alterado sem pedido explícito para aquela alteração**, e com cópia antes. Registro em arquivo não é autorização.

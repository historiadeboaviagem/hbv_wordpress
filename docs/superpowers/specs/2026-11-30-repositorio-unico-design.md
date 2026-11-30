# Repositório único do WordPress (hbv_wordpress)

> **Nota de 30/11/2026:** este documento descreve a estrutura anterior (`wp-content/plugins/` e `wp-content/themes/` dentro do repositório, com destino em `public_html`). Desde a reorganização, `plugins/` e `themes/` ficam na raiz e o destino do deploy é `public_html/wp-content/`. Os caminhos abaixo são mantidos como registro histórico.

Data: 2026-11-30. Situação: aprovado em 2026-11-30, com a integração do PR #1 do tema antes da migração (decisão posterior à aprovação).

## Intenção
Reunir o plugin `hbv-core` e o tema em `historiadeboaviagem/hbv_wordpress`, com a estrutura de pastas do WordPress, por recomendação da hospedagem (Hostinger). A implantação passa a sair desse repositório.

## Objetivos, não objetivos e o que seria fracasso
- **Objetivos:** código dos dois componentes num repositório, com autoria e commits originais; estrutura pronta para o deploy por Git da Hostinger em `public_html`; ambiente local funcionando a partir do repositório novo.
- **Não objetivos:** na migração, mudar o comportamento do tema ou do plugin ou subir versões (a integração do PR #1, anterior a ela, muda os dois pontos no tema); implantar em produção; criar CI.
- **Fracasso:** o deploy apagar ou sobrescrever arquivos do site que não vêm do repositório; perder o histórico; expor na web `docs/`, `tools/` ou o `.git`.

## Restrições
- A conta dona é de usuário e o `renpv` é colaborador. Autorizar o app da Hostinger (a confirmar, mas previsto) e arquivar repositórios cabem à conta dona.
- O repositório é público.
- A Hostinger não executa build e substitui arquivos na pasta de destino. A documentação, lida em 2026-11-30, não diz se o deploy apaga o que não está no repositório ([docs](https://docs.hostinger.com/websites/git), [suporte](https://www.hostinger.com/support/1583302-how-to-deploy-a-git-repository-in-hostinger/)).

## Caminhos considerados
| Caminho | Troca | Decisão |
|---|---|---|
| A. `git subtree add`, sem `--squash` | mantém os commits originais; o log filtrado pelo caminho novo não mostra bem o período anterior | **escolhido**: nada é reescrito |
| B. `git filter-repo` | histórico consultável pelo caminho novo; muda os identificadores e perde assinaturas | descartado |
| C. Copiar arquivos | simples; histórico fica só nos repositórios antigos | descartado |

Submódulos foram descartados: o código continuaria separado, e a Hostinger não documenta suporte a eles.

## Estrutura final
```
hbv_wordpress/
├── .github/            README.md, .htaccess
├── .gitignore
├── docs/               .htaccess, hbv-core/, hbv-memoria/, superpowers/
├── tools/              .htaccess, migracao/
└── wp-content/
    ├── plugins/hbv-core/
    └── themes/hbv-memoria/
```
- **Sem arquivo na raiz que exista numa instalação do WordPress.** Em especial, sem `.htaccess` na raiz, que substituiria o do site.
- O README geral fica em `.github/`, que o GitHub exibe na página inicial. Cada `.htaccess` nega todo acesso à sua pasta (`Require all denied`).
- `README.md`, `CHANGELOG.md` e `readme.txt` de cada componente ficam dentro dele.
- O `.gitignore` da raiz ignora tudo em `wp-content/` exceto as duas pastas, além de `wp-config.php`, `.env` e o que os dois repositórios já ignoravam. Núcleo, `uploads` e plugins de terceiros não entram.

## Antes da migração: PR #1 do tema
- Resolver, na própria branch, os conflitos com a `main` do `wp_theme_hbv`, por merge da `main` na branch (sem rebase, para não reescrever o commit publicado).
- Preservar o que a `main` ganhou até a 1.2.1 e o que o PR acrescenta. Como a `main` já passou da 1.1.0 anunciada no PR, a versão é renumerada.
- Testar o tema num WordPress antes do merge, porque o PR ainda não foi testado em um.
- O merge na `main` depende de aprovação explícita do Renato.
- A migração só começa com todas as branches dos dois repositórios mescladas na `main`, conferido de novo na hora.

## Como fazer
1. **Base:** commit inicial com `.gitignore` e README, enviado direto à `main`. O repositório está vazio e não há onde abrir PR. A trava local é liberada só para esse envio (`regras.permitirMain`) e religada em seguida.
2. **Branch de migração:** `git subtree add` da `main` de cada repositório (`hbv-core` em `f49ddcd`, tema na ponta da `main` depois do PR #1; o identificador usado é registrado no PR).
3. **Prova de igualdade**, antes de mover qualquer coisa: a árvore de cada pasta (`git rev-parse HEAD:<pasta>`) é igual à árvore da `main` de origem.
4. **Reorganização**, em commit separado: `docs/` dos dois vai para `docs/<componente>/`, e `tools/` do plugin vai para `tools/`. Atualizar as referências em comentários, READMEs, `readme.txt` e instruções de uso dos scripts. Entradas de `.gitattributes` e `.gitignore` que perderem o alvo são ajustadas.
5. **PR** para a `main`, integrado com **merge commit**. Squash ou rebase desfariam a preservação do histórico.

## Verificação
- Árvores iguais no passo 3; `php -l` em todos os PHP; busca sem referências a caminhos antigos.
- No `hbv-local`, apontar `THEME_PATH` e `PLUGIN_PATH` para as pastas novas: plugin e tema ativam, e a página inicial e um arquivo do acervo abrem sem erro.
- **Teste de deploy numa instalação descartável da Hostinger**, com backup, pelo fluxo com GitHub e destino `public_html`:
  - arquivos-marcadores criados antes em `public_html`, `wp-content/uploads`, `wp-content/plugins` e `wp-content/themes`, e o `.htaccess` do site, continuam intactos depois de dois deploys;
  - num dos deploys, um arquivo removido do repositório permite ver se a remoção chega ao servidor;
  - o site abre e lista o tema e o plugin;
  - pedidos a `/docs/…`, `/tools/…`, `/.github/…` e `/.git/HEAD` não entregam conteúdo.
- Se qualquer marcador sumir, mudar ou algo ficar exposto, a implantação para e o desenho volta para revisão (a alternativa a avaliar é GitHub Actions com envio por SSH só das duas pastas).

## Depois do teste
- A conta dona arquiva `hbv-core` e `wp_theme_hbv`. Até lá, não receber commits.

## Em aberto
- Em qual site e pasta da Hostinger será o teste e o primeiro deploy real, e que conteúdo existe lá. Não impede a migração do código; impede o teste de deploy. Se o site já usa o tema em outra pasta, o nome dela é revisto antes.

## Fica a critério de quem implementar
Mensagens de commit e texto do README.

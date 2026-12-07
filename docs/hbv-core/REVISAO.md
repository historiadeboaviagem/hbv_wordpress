# Revisão editorial

A migração do acervo deixou alguns casos que um programa não consegue decidir sozinho: um papel
que talvez esteja errado, um link que não leva a lugar nenhum, uma data que não bate com a página
do mês. Cada um desses casos aparece numa tela do painel, para uma pessoa decidir.

O guia para quem revisa está no repositório de operação (`hbv-operacao`, `editorial/painel-revisao.md`). Este documento é para quem administra.

---

## Para quem administra

### Como funciona

Cada caso é uma linha da tabela `{prefixo}hbv_revisao`. Um script externo (Python) gera um TSV
com os casos; a importação é feita pelo painel (ou pelo WP-CLI, no ambiente local); a revisora decide na tela. A tabela é criada na ativação do plugin e,
como o plugin já está ativo nos sites, também no primeiro acesso ao painel (ou primeiro comando
WP-CLI) depois da atualização para a 0.8.0: a option `hbv_core_revisao_db` guarda a versão do
esquema e, quando ela difere da do código, a tabela, a capability e o papel são conferidos de novo.

### Formato do TSV de entrada

UTF-8, separado por tabulação, cabeçalho obrigatório com estas 7 colunas, nesta ordem:

```
chave	tipo	post_id	resumo	evidencia	acao	parametros
```

| Coluna | Regra |
|---|---|
| `chave` | Identificador estável do caso, até 64 caracteres, único. Importar de novo a mesma chave não faz nada (a decisão fica como está). Sugestão: `tipo:post_id:detalhe`. |
| `tipo` | `papel`, `sem_biografia`, `link_quebrado`, `data_divergente`, `data_conflito`, `obito_sem_texto`, `duplicado`, `obra_capa`, `obra_resenha`, `obra_titulo`, `amostra`, `novo` ou `outro`. |
| `post_id` | `0` (sem conteúdo ligado) ou o ID de um conteúdo existente. Obrigatório (maior que 0) em todas as ações, menos `nenhuma`. |
| `resumo` | Frase curta que aparece na lista, até 255 caracteres. |
| `evidencia` | Texto livre (trecho, motivo). Pode ter várias linhas. Pode ficar vazio. |
| `acao` | `nenhuma`, `termo`, `meta`, `link` ou `publicar`. |
| `parametros` | Objeto JSON; ver abaixo. Vazio equivale a `{}`. |

Nos campos, escreva `\t` para uma tabulação, `\n` para uma quebra de linha e `\\` para uma barra
invertida. Não use aspas para cercar campos: aspas são texto comum.

Parâmetros por ação:

| Ação | Parâmetros | O que a tela faz ao aplicar |
|---|---|---|
| `termo` | `{"taxonomia":"hbv_papel","termo":"vereador"}` | Acrescenta o termo (pelo slug, que tem de existir) ao conteúdo, sem tirar os que ele já tem. A taxonomia tem de ser do tipo do conteúdo. |
| `meta` | `{"campo":"nascimento","valor":"12/03/1890"}` | Grava o campo da ficha (nome sem o prefixo `hbv_`; `fontes` também vale). O valor passa por `hbv_sanitize_field()`. |
| `link` | `{"de":"http://.../x","para":"/biografias/x/"}` ou `{"de":"...","para":"","remover":1}` | Troca o `href` exatamente igual a `de` por `para` (http, https ou começando com `/`), ou tira o `<a>` e mantém o texto. `para` pode vir vazio quando não há sugestão: a revisora informa o endereço na tela (sem ele, só remover). Grava com `wp_update_post`, que cria uma revisão do WordPress. |
| `publicar` | `{}` | Publica o conteúdo se estiver em rascunho ou pendente. |
| `nenhuma` | `{}` | Sem botão de aplicar: só "Resolvi à mão" e "Rejeitar". |

### Importar e exportar pelo painel (homologação e produção)

Em homologação e produção não há WP-CLI (a hospedagem não tem SSH): use o menu
**Revisão editorial > Importar e exportar**. A subpágina exige a capability `manage_options`
(administradores); o papel "Revisor(a) de conteúdo" não a tem e não vê essa página.

- **Importar casos**: envie o `.tsv` (extensão `.tsv` ou `.txt`, até 5 MB). O nome do lote é opcional
  (a-z, 0-9 e hífen) e a caixa **Só simular** vem marcada: rode primeiro assim, confira o resultado
  e só depois desmarque para gravar. O resultado mostra as contagens por tipo e até 50 linhas com
  problema, e o relatório completo vai para `wp-content/uploads/hbv-migracao/<lote>.tsv` (como no
  CLI). O resultado na tela dura 10 minutos. Arquivo maior que 5 MB: divida em partes.
- **Exportar casos**: baixa `revisao-AAAAMMDD-HHMMSS.tsv` no mesmo formato do `wp hbv revisao exportar`,
  com filtros opcionais de situação e tipo.
- **Remover os pendentes de um lote**: escolha o lote (a lista mostra quantos pendentes ele tem) e
  marque a confirmação. Casos já decididos ficam.

Se o servidor limitar o tamanho de envio (`upload_max_filesize`) abaixo de 5 MB, a tela avisa que o
arquivo é grande demais.

### Comandos (ambiente local)

O WP-CLI faz o mesmo que a subpágina e usa o mesmo código. Vale no ambiente local.

```bash
# Conferir o arquivo sem gravar
wp hbv revisao importar casos.tsv --simular

# Importar (lote padrão: revisao-AAAAMMDD-HHMMSS, em UTC)
wp hbv revisao importar casos.tsv --lote=revisao-1

# Quadro de casos por tipo e situação
wp hbv revisao status

# Guardar as decisões (ou levar de um ambiente a outro)
wp hbv revisao exportar > revisao-completa.tsv
wp hbv revisao exportar --situacao=rejeitado --tipo=papel > rejeitados.tsv

# Apagar os casos ainda pendentes de um lote (pede confirmação; --yes dispensa)
wp hbv revisao remover --lote=revisao-1
```

A importação valida cada linha (tipo e ação conhecidos, `post_id` existente, JSON com as chaves da
ação, termo e campo que existem) e grava um relatório em
`wp-content/uploads/hbv-migracao/<lote>.tsv` (colunas `linha`, `chave`, `resultado`, `motivo`), com
`<lote>-simulacao.tsv` na simulação. Resultados: `importado`, `já existe`, `inválido`. O comando
mostra também as contagens por tipo e resultado.

`remover` só apaga casos **pendentes** do lote; os já decididos ficam, para não perder decisões.
A saída de `exportar` usa as mesmas regras de `\t`, `\n` e `\\`; ela serve de arquivo morto das
decisões, mas o `importar` lê só as 7 colunas de entrada e cria sempre casos pendentes.

### Permissões

- Capability **`hbv_revisar`**: dá acesso ao menu e às decisões. É concedida ao papel
  Administrador.
- Papel **`hbv_revisor`** ("Revisor(a) de conteúdo"): as mesmas capabilities do papel Editor mais
  `hbv_revisar`. É criado automaticamente.
- Para aplicar uma sugestão, a pessoa também precisa poder editar o conteúdo (`edit_post`) e, para
  publicar, `publish_post`. A tela confere isso no servidor a cada clique.

Dar o papel à revisora: **Usuários > Editar** o usuário > campo **Papel** > "Revisor(a) de
conteúdo". Ou pelo WP-CLI:

```bash
wp user set-role <login> hbv_revisor
```

O plugin **não tem desinstalação** (`uninstall.php`) nesta versão. Desativar ou remover o plugin
não apaga a tabela, o papel nem a capability. Para remover tudo à mão:

```bash
wp role delete hbv_revisor
wp cap remove administrator hbv_revisar
wp db query "DROP TABLE IF EXISTS $(wp db prefix)hbv_revisao"
wp option delete hbv_core_revisao_db
```

### Observações técnicas

- O histórico de cada caso é uma linha por decisão: `AAAA-MM-DD HH:MM — login — ação — observação`.
- Casos aplicados guardam o valor anterior (`valor_anterior`, JSON) para desfazer à mão; no caso de
  link, o texto antigo fica nas revisões do WordPress.
- O CSS (`assets/admin-revisao.css`) só é carregado nessa tela; não há scripts.

# HBV Core

Plugin do acervo **História de Boa Viagem** (historiadeboaviagem.com.br). Guarda o modelo de
conteúdo do site, separado do tema, para que trocar de tema não esconda biografias, lugares e
logradouros do painel.

Requer WordPress 6.4+ e PHP 7.4+. Testado com WordPress 7.1 e PHP 8.3 (mesmas versões da produção).

## O que o plugin registra

| Tipo | Endereço | Taxonomias próprias |
|---|---|---|
| `hbv_pessoa` (Biografia) | `/biografias/` | Papel na história (`hbv_papel`) |
| `hbv_lugar` (Lugar, hierárquico) | `/lugares/` | Tipo de lugar (`hbv_tipo_lugar`) |
| `hbv_logradouro` (Logradouro) | `/logradouros/` | |
| `hbv_fato` (Data e fato) | `/datas-e-fatos/` | |
| `hbv_obra` (Obra ou documento) | `/obras/` | Tipo de obra (`hbv_tipo_obra`), Autoria (`hbv_autoria`) |
| `hbv_instituicao` (Instituição) | `/instituicoes/` | Tipo de instituição (`hbv_tipo_instituicao`) |
| `hbv_norma` (Norma jurídica) | `/normas/<slug>/`, sem arquivo | |

Nos seis primeiros tipos e em posts e páginas: **Tema** (`hbv_tema`) e **Período histórico**
(`hbv_periodo`, com ano inicial e final). O `hbv_norma` fica fora de `hbv_cpts()` e dessas
taxonomias, para que o tema não mostre normas nas listagens, na busca e na linha do tempo.
Os campos da ficha estão em `includes/meta.php` (`hbv_fields_for()`) e, para as normas, em
`includes/normas.php` (`hbv_norma_campos()`). Todos aparecem na API REST como meta `hbv_<campo>`.

Nenhuma ficha tem campo de fontes. As fontes são citadas no texto com os shortcodes `[hbv_obra]`
e `[hbv_norma]`, inseridos pelos botões do editor. A seção **Referências** (ABNT) é montada a partir
das obras e normas citadas, e as páginas citadas mostram "Citada em". Os demais itens do acervo têm
shortcodes próprios (ver [Citação de itens do acervo](#citação-de-itens-do-acervo)). A meta antiga
`hbv_fontes` só existe no conteúdo migrado. Detalhes no
[guia do template](../../docs/hbv-memoria/GUIA-DO-TEMPLATE.md#2-modelo-de-conteúdo).

## Normas jurídicas

O tipo `hbv_norma` guarda leis, decretos, emendas e outras normas de qualquer esfera:

- `includes/normas.php`: registro do tipo, campos (esfera, tipo, número, ano, data, ementa,
  complemento, fonte, código e páginas oficiais, observação), chave de duplicidade
  (`hbv_norma_chave`) e a regra que passa a norma de "automática" para "manual" quando a revisora
  edita um campo vindo da fonte.
- `includes/normas-importacao.php`: tela **Normas jurídicas > Buscar e importar**, que consulta o
  site da Câmara Municipal de Boa Viagem (só leitura) e importa uma norma por vez, já publicada
  (como rascunho, se quem importa não tem permissão de publicar).
- `includes/normas-citacao.php`: shortcode `[hbv_norma id="" formato="curto|extenso|completo"]`,
  índice de citações (`_hbv_norma_citada`), página pública da norma e a rota
  `GET /wp-json/hbv/v1/normas?q=` (só para quem pode editar).
- `includes/citacao-publica.php` e `includes/citacao-formatos.php`: botão Citar (ABNT NBR 6023 e
  APA 7) e a seção Referências.

Lugares e logradouros apontam para a norma no campo `hbv_lei`.

## Ficha de instituição

Endereço, telefone, sites e redes sociais não são campos da ficha: o endereço é citado no texto
(com `[hbv_logradouro]`) e os contatos ficam na seção "Contato".

- **Fundação ou inauguração** (`hbv_fundacao`): data completa, digitada como dd/mm/aaaa. Ela
  preenche `hbv_fundacao_dia`, `hbv_fundacao_mes` e `hbv_fundacao_ano`. Sem a data completa,
  preencha só o que se souber.
- **Fato de fundação** (`hbv_fato_fundacao`): quando aponta um fato publicado, o dia, o mês e o
  ano vêm do fato, e a instituição não se repete na lista de fundações do mês. Reinaugurações e
  festejos são fatos à parte, citados no texto.

## Citação de itens do acervo

`[hbv_pessoa]`, `[hbv_lugar]`, `[hbv_logradouro]`, `[hbv_fato]` e `[hbv_instituicao]` aceitam
`id` e, opcionalmente, `texto` (link com o nome) ou `formato="fonte"`, que mostra
"(SOBRENOME, ano)" de quem assina a página citada (ano da publicação) e coloca a página na seção
Referências, como obras e normas. Ao salvar o conteúdo, os IDs citados são indexados
(`_<tipo>_citado`), o que gera "Citados neste texto" abaixo do conteúdo e "Citado em" na página
citada (`includes/acervo-citacao.php`). Só itens publicados viram link e entram nas listas.

Quando um conteúdo cita outro por shortcode (inclusive `[hbv_obra]` e `[hbv_norma]`), o
pingback antigo que ele deixou na página citada não é mais exibido
(`includes/pingbacks-citacao.php`). A comparação usa o endereço atual e o `_hbv_caminho_antigo`
do remetente. Nada é apagado do banco.

## Funções usadas pelo tema

O tema `hbv-memoria` (1.1.0+) chama estas funções; mudar a assinatura delas quebra o tema:

- `hbv_post_type_defs()`, `hbv_cpts()` — tipos de conteúdo
- `hbv_taxonomy_defs()`, `hbv_seed_terms()` — taxonomias e termos padrão
- `hbv_fields_for( $post_type )`, `hbv_month_names()` — campos da ficha
- `hbv_fundacao_texto( $id )`, `hbv_fundacao_fato( $id )` — fundação de instituições
- `hbv_obra_autores_nomes( $id )`, `hbv_obra_autores_links( $id )` — autoria na ficha da obra

## Instalação e atualização

1. Atualize o tema para a versão 1.1.0 ou superior **antes** de ativar o plugin. Com o tema
   1.0.x ativo, o plugin não carrega e mostra um aviso no painel (as duas versões declaram as
   mesmas funções).
2. Envie a pasta `hbv-core` para `wp-content/plugins/` e ative. A ativação cria os termos padrão
   (sem duplicar) e atualiza os links permanentes.

Desativar ou remover o plugin **não apaga** conteúdo, termos ou campos: eles continuam no banco
e voltam a aparecer ao reativar.

## Desenvolvimento local

O ambiente de [`docs/ambiente-local/`](../../docs/ambiente-local/INSTALACAO.md) (Docker no WSL) monta esta pasta em `wp-content/plugins/hbv-core`.

```bash
./scripts/wp.sh plugin activate hbv-core
./scripts/wp.sh post-type list --fields=name,label --format=table
```

## Migração

Comandos WP-CLI (`wp hbv migracao converter|desfazer|status|verificar`) convertem os posts atuais
para os tipos do plugin, com registro por lote, desfazer e redirecionamento 301 dos endereços
antigos (módulo `includes/redirecionamentos.php`, sempre ativo; desligável com o filtro
`hbv_core_redirecionar`). Rodam só no ambiente local. Fluxo, formato do plano e regras em
[`docs/hbv-core/MIGRADOR.md`](../../docs/hbv-core/MIGRADOR.md); ajuda com `wp help hbv migracao converter`.

Desde a 0.3.0, `wp hbv migracao obras` divide as páginas de bibliografia e discografia em uma
obra por livro ou disco (taxonomia Autoria) e `wp hbv migracao titulos` aplica títulos revisados.

Desde a 0.4.0, `wp hbv migracao meses` divide as 12 páginas de mês (janeiro a dezembro) em fatos
(`hbv_fato`), grava dia e mês de nascimento e falecimento nas biografias e guarda o texto de cada
mês na option `hbv_meses`; o endereço antigo (`/janeiro/`) redireciona por caminho fixo.

Desde a 0.5.0, `wp hbv migracao campos` grava campos da ficha (post meta) em qualquer tipo, a partir
de um TSV (`id`, `campo`, `valor`, `modo`, `fonte`), com simulação, relatório e desfazer por lote.

Desde a 0.6.0, o `campos` também define o pai de um post hierárquico (`post_parent`, ex.: localidade dentro de distrito) e acrescenta termos de taxonomia (`tax:hbv_papel`), com desfazer por lote.

Desde a 0.7.0, `wp hbv migracao links` reescreve os links internos dos textos para os endereços novos (com relatório dos não resolvidos, desfazer por lote e `limpar` dos originais).

## Revisão editorial

Desde a 0.8.0, o menu **Revisão editorial** reúne os casos duvidosos que a migração deixou, para uma
revisora (papel "Revisor(a) de conteúdo", capability `hbv_revisar`) aplicar a sugestão, resolver à mão
ou rejeitar. Os casos são importados por `wp hbv revisao importar` (TSV gerado fora). Guia para quem
revisa e para quem administra em [`docs/hbv-core/REVISAO.md`](../../docs/hbv-core/REVISAO.md).

## Próximos módulos (plano de modernização)

Compartilhar e Open Graph, como citar, dados
estruturados, kit de divulgação, Hoje na história, relacionamentos, contribua, mapa e visitas
sem rastreio. Cada um entra como módulo em `includes/`.

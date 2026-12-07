# Guia do template WordPress: História de Boa Viagem — Memória

Tema clássico (PHP). Desde a versão 1.1.0, os tipos de conteúdo, as taxonomias e os campos da ficha ficam no plugin **HBV Core** (`plugins/hbv-core/` deste repositório), e o tema cuida só da apresentação. Requer WordPress 6.4 ou superior e PHP 7.4 ou superior.

## 1. Instalação em seis passos

1. Em Aparência > Temas > Adicionar > Enviar tema, envie `hbv-memoria.zip` e ative.
2. Em Plugins, envie e ative o **HBV Core**. Ao ativar, ele registra os tipos de conteúdo, cria os termos padrão (temas, períodos, tipos de lugar, papéis, tipos de obra e de instituição) e atualiza os links permanentes. Sem o plugin, o tema funciona como tema de blog e mostra um aviso no painel.
3. Em Ferramentas > Estrutura inicial HBV, clique em "Criar estrutura inicial". Isso cria as páginas de seção e o menu principal de três níveis, igual ao mapa do site. Pode ser repetido sem duplicar nada.
4. Em Configurações > Leitura, escolha "Uma página estática" para a página inicial (por exemplo a página Editorial) e uma página de postagens. O tema usa `front-page.php` nos dois casos.
5. Em Aparência > Personalizar, defina o logotipo, o lema do site e a imagem do cabeçalho (1600 x 560 px, ideal: foto do Açude Vieirão). A imagem aparece no hero da home.
6. Em Configurações > Links permanentes, escolha "Nome do post". Salve para regenerar as regras.

Com WP-CLI, o mesmo sem usar o painel: `wp theme install hbv-memoria.zip --activate`, `wp plugin install hbv-core.zip --activate`, `wp rewrite structure '/%postname%/' --hard` e `wp rewrite flush --hard`. A criação da estrutura inicial é feita pela tela de Ferramentas (uma ação de um clique).

## 2. Modelo de conteúdo

| Tipo | Endereço | Campos da ficha (meta `hbv_<campo>`) | Taxonomias próprias |
|---|---|---|---|
| Biografia (`hbv_pessoa`) | `/biografias/` | Apelido, nascimento (texto, mais dia, mês e ano numéricos), local de nascimento, falecimento (texto, mais dia, mês e ano numéricos), ocupação (lista), mandato | Papel na história |
| Lugar (`hbv_lugar`, hierárquico) | `/lugares/` | Lei ou decreto (relação com uma norma), lei ou decreto em texto original (só leitura), tipo de localização (ponto, trajeto ou área), localização no mapa (GeoJSON) | Tipo de lugar |
| Logradouro (`hbv_logradouro`) | `/logradouros/` | Tipo (avenida, rua, travessa, beco, estrada), homenageado (biografia), homenageado em texto (só leitura), lugar (normalmente o bairro), lei de denominação (relação com uma norma), lei em texto original (só leitura), nome anterior, tipo de localização, localização no mapa | |
| Data e fato (`hbv_fato`) | `/datas-e-fatos/` | Dia, mês, ano | |
| Obra ou documento (`hbv_obra`) | `/obras/` | Tipo de referência (livro, artigo, reportagem, página, tese, documento, filme, entrevista), periódico, volume, instituição, ano, editora ou veículo, cidade, link, data de acesso, edição, ISBN, páginas, tiragem, estúdio, músicas | Tipo de obra, Autoria |
| Instituição (`hbv_instituicao`) | `/instituicoes/` | Rede, fundação (data completa, ou dia, mês e ano, ou fato de fundação; com mês, entra em "Instituições fundadas em") | Tipo de instituição |
| Norma jurídica (`hbv_norma`) | `/normas/<slug>/` (sem arquivo) | Esfera, tipo, número, ano, data de publicação, ementa, complemento, fonte (manual ou automática), código na fonte oficial, página oficial, PDF oficial, observação para revisão | nenhuma |
| Artigo (post) e Página | padrão do WordPress | nenhum | |

A lista exata, com rótulos e textos de ajuda, está em `hbv_fields_for()` (`includes/meta.php`) e, para as normas, em `hbv_norma_campos()` (`includes/normas.php`). Os campos de relação usam busca com uma escolha e os de lista guardam os valores separados por "; " (`includes/campos-token.php`).

**Tema e período.** As taxonomias **Tema** (Cultura, Economia, Educação, Saúde, Turismo...) e **Período histórico** (os sete momentos, com ano inicial e final editáveis) valem para posts, páginas e os seis tipos do acervo. As normas ficam de fora.

**Autoria.** A taxonomia `hbv_autoria` (só em obras) é a fonte única de autor para citações, referências e ficha. Cada termo pode ligar a uma biografia (`hbv_pessoa`, campo "Biografia no acervo", e a ficha da obra passa a ligar o nome a ela) e ter o nome em citações bibliográficas (SOBRENOME, Nome), e cada obra define a ordem dos autores (`includes/autoria.php`).

**Fontes e citações.** Nenhuma ficha tem campo de fontes. As fontes e os itens do acervo são citados no próprio texto, com os botões do editor que inserem shortcodes (plugin HBV Core 0.10.0 ou superior):

| Shortcode | Resultado no texto |
|---|---|
| `[hbv_obra id="123" pagina="34"]` | (SOBRENOME, 2002, p. 34) |
| `[hbv_norma id="98352"]`, com `formato="extenso"` ou `formato="completo"` | Lei nº 414/1984, Lei nº 414, de 12 de dezembro de 1984, ou a forma completa com esfera e complemento |
| `[hbv_pessoa id=""]`, `[hbv_lugar id=""]`, `[hbv_logradouro id=""]`, `[hbv_fato id=""]` e `[hbv_instituicao id=""]` | Link para o item, com o título dele ou com o atributo `texto`. Com `formato="fonte"` mostra (SOBRENOME, ano), de quem assina a página, e a página entra em Referências. Botões "Citar biografia", "Citar lugar", "Citar logradouro", "Citar data e fato" e "Citar instituição" |

Ao salvar, o plugin indexa as citações (metas `_hbv_obra_citada`, `_hbv_norma_citada`, `_hbv_fonte_citada` e `_<tipo>_citado`, como `_hbv_pessoa_citado`). Nos seis tipos do acervo, a seção **Referências** (ABNT, em ordem alfabética) é montada a partir das obras, normas e páginas do site (formato `fonte`) publicadas e citadas no texto, e a revisora pode ocultá-la na caixa "Referências" do editor. A página da obra e da norma mostra a lista "Citada em". Os itens do acervo geram a seção "Citados neste texto" abaixo do conteúdo que cita e a lista "Citado em" na página citada. O pingback antigo de quem já cita a página deixa de ser exibido. Todo conteúdo do acervo também ganha o botão **Citar**, com ABNT NBR 6023 e APA 7.

A meta antiga `hbv_fontes` (uma fonte por linha) não é mais editada no painel. Ela só existe no conteúdo migrado, e o tema ainda a mostra em "Fontes e bibliografia" (`hbv_fontes()` em `inc/template-tags.php`) quando está preenchida, menos nos fatos.

Tipos, taxonomias e campos são registrados pelo plugin HBV Core (`includes/post-types.php`, `includes/normas.php`, `includes/taxonomies.php` e `includes/meta.php`). Os campos estão na API REST, então podem ser usados em importações e em integrações.

### Normas jurídicas (`hbv_norma`)

Leis, decretos, emendas e outras normas de qualquer esfera citadas no acervo. O tipo é registrado à parte, fora de `hbv_cpts()`, para que as listagens, a linha do tempo, a busca e a home do tema não mostrem normas. Por isso a página de uma norma usa `single.php`, e não `single-hbv.php`, e não há arquivo `/normas/`.

- **Identificação.** Esfera, tipo, número e ano formam a chave da norma (meta `hbv_norma_chave`, gravada ao salvar), usada para não cadastrar a mesma norma duas vezes.
- **Tipos aceitos.** Lei, Lei Complementar, Lei Orgânica, Emenda à Lei Orgânica, Decreto, Decreto Legislativo, Decreto-Lei, Resolução, Portaria, Emenda Constitucional, Constituição Estadual, Constituição Federal, Medida Provisória, Regimento Interno e Outro.
- **Importação.** Em Normas jurídicas > Buscar e importar, quem pode editar busca na Câmara Municipal de Boa Viagem por tipo, ano e número e importa uma norma por vez, já publicada (como rascunho, se não tiver permissão de publicar) e com fonte "automática" (`includes/normas-importacao.php`). Se a revisora mudar um campo vindo da fonte (tipo, esfera, número, ano, data, ementa, página ou PDF oficial), a norma passa a "manual" e deixa de ser atualizada pela importação.
- **Página pública.** O plugin acrescenta ao conteúdo a citação completa, a ementa, os links "Ler o PDF oficial" e "Página oficial" e a lista "Citada em" (`hbv_norma_conteudo()` em `includes/normas-citacao.php`). O editor tem só título, revisões e autor, sem texto.
- **Relações.** Lugares (`hbv_lei`) e logradouros (`hbv_lei`) apontam para a norma que os criou ou nomeou. O texto anterior à conversão fica em `hbv_lei_texto` e só aparece na ficha enquanto a norma não estiver publicada.
- **API.** `GET /wp-json/hbv/v1/normas?q=<texto ou número>` (só para quem pode editar) devolve até 20 normas com os formatos curto, extenso e completo, para o modal de citação.
- **Listagem no painel.** Filtros por esfera e tipo (`includes/filtros-listagem.php`).

## 3. Templates

| Arquivo | Função |
|---|---|
| `front-page.php` | Home: hero com busca, cards de números do acervo, seções com ícone, sete momentos, fatos do mês, quem nasceu neste dia, biografias sorteadas, recentes e convite à colaboração |
| `page-templates/page-secao.php` | Portal de seção: texto, subpáginas em cartões e conteúdos do mesmo tema |
| `page-templates/page-linha-do-tempo.php` | Os sete períodos com os conteúdos mais recentes de cada um |
| `single.php` | Artigo longo, com selos, ficha, fontes, compartilhar, anterior e próximo, comentários |
| `single-hbv.php` | Biografia, lugar, logradouro, fato, obra e instituição (os tipos de `hbv_cpts()`). A norma jurídica usa `single.php`, com o conteúdo montado pelo plugin |
| `page.php` | Páginas comuns |
| `archive-hbv_pessoa.php` | Índice A–Z com filtro por nome e ocupação |
| `archive-hbv_logradouro.php` | Listas numeradas por tipo (avenidas, ruas, travessas) com filtro |
| `archive-hbv_fato.php` | Calendário com abas de mês (`?hbv_mes=1` a `12`); na visão de um mês mostra a abertura, os fatos, quem nasceu e morreu no mês e a bibliografia |
| `archive-hbv.php` | Lugares, obras e instituições, com atalhos por tipo |
| `archive.php` | Arquivos de tema, período, papel e demais taxonomias |
| `search.php`, `404.php`, `index.php` | Busca em todo o acervo, página não encontrada e publicações |
| `template-parts/card.php`, `fato.php`, `aniversarios.php` | Cartão (padrão, pessoa, seção, com ícone), item de data e fato e lista de aniversários por dia |
| `template-parts/tabbar.php` | Barra inferior do celular e painel "Menu" (chamado em `footer.php`) |
| `inc/icons.php` | Ícones SVG próprios e mapa de ícone por seção |

### Arquivo de um mês e aniversários (tema 1.2.0, plugin HBV Core 0.4.0 ou superior)

O endereço `/datas-e-fatos/?hbv_mes=N` (N de 1 a 12; o antigo `/janeiro/` redireciona para ele) mostra, nesta ordem: abertura do mês, datas e fatos, "Nasceram em <mês>", "Morreram em <mês>" e bibliografia. Na visão "Ano todo" só aparecem os fatos.

**Fatos sem dia.** A consulta inclui os fatos que têm só o mês (por exemplo "Campanhas governamentais de janeiro"): a meta `hbv_dia` pode não existir. Eles vêm primeiro no mês, com o selo "mês" e a linha "Ao longo de janeiro".

**Option `hbv_meses`.** Gravada pelo plugin. Array indexado de 1 a 12; cada item tem `abertura_html` (HTML do texto de abertura, filtrado com `wp_kses_post`) e `bibliografia` (lista de textos, uma referência por item, escapados na saída). O tema lê tudo com `hbv_get_mes_info( $mes )` (`inc/template-tags.php`), que devolve as duas chaves vazias se faltar algo. Outras chaves do item são ignoradas.

**Metas de biografia.** Numéricas: `hbv_nascimento_dia`, `hbv_nascimento_mes`, `hbv_nascimento_ano`, `hbv_falecimento_dia`, `hbv_falecimento_mes`, `hbv_falecimento_ano`. O ano é opcional (só aparece entre parênteses quando existe) e quem tem mês sem dia vai para o grupo "Dia não informado", no fim. `hbv_get_pessoas_por_data( $tipo, $mes, $dia, $limite )` faz a consulta (até 400 biografias, sem contagem total e sem cache de termos) e ordena em PHP por dia e nome.

**Sem o plugin.** Se `hbv_core_active()` for falso, as funções devolvem listas vazias e nenhuma seção nova é impressa; nada gera erro.

**Home.** "Nasceram neste dia" mostra até seis biografias cujo `hbv_nascimento_dia` e `hbv_nascimento_mes` são os de hoje no fuso do site (`wp_date`), com o link "Ver o mês completo". Sem resultados, a seção não aparece.

## 4. Editor de blocos

Padrões em "História de Boa Viagem" (botão + do editor): As informações básicas, Momento histórico, Citação com fonte, Texto de lei ou decreto, Imagem histórica com legenda, Cronologia, Nota do editor e Bibliografia. Há também estilos de bloco (Citação de fonte, Texto de lei, Imagem histórica, Nota do editor). O editor mostra o texto com o mesmo visual do site e a paleta do tema.

Fluxo recomendado para um artigo: escolher o tipo, preencher a ficha, aplicar tema e período, escrever com os padrões e citar as fontes no texto com os botões de citar obra e norma (a seção Referências é montada sozinha). Para biografias, lugares, logradouros, datas e fatos e instituições, use o botão "Citar do acervo" (ver a seção 2). O que virar citação sai das listas manuais de referência.

## 5. Mapa do menu principal

O menu criado pela estrutura inicial reproduz o site atual. Itens que eram categorias agora apontam para destinos reais:

| Menu | Destino no novo tema |
|---|---|
| A Economia, Os Recursos Hídricos | Termos do tema Economia e Recursos hídricos |
| Os Distritos, As Localidades, Os Bairros, As Praças, As Necrópoles | Lugares filtrados por tipo |
| Os Cartórios, Rede Pública, Rede Privada, A Hospedagem, Clubes e Casas de Shows | Instituições filtradas por tipo |
| Atenção Primária, Secundária e Terciária | Subtipos de Rede pública |
| As Biografias | Índice A–Z |
| As Datas e os Fatos | Calendário por mês |
| Avenidas, Ruas e Travessas | Relação numerada de logradouros |
| A Literatura, A Música, O Cinema | Obras filtradas por tipo |
| O Governo, As Primeiras-damas | Biografias filtradas por papel |

As entradas "Rede Pública" e "Rede Privada", que hoje apontam para a home, passam a ter destino próprio.

## 6. Migração do conteúdo atual

1. Exportar o site atual (Ferramentas > Exportar > Todo o conteúdo) e guardar a cópia.
2. Manter os endereços (slugs) das páginas existentes; a estrutura inicial já usa os endereços atuais, por exemplo `/a-historia-da-cidade-de-boa-viagem/`.
3. Converter por lotes, com WP-CLI ou um plugin de importação (por exemplo WP All Import), na ordem: biografias (nome e ocupação do índice atual viram título e campo Ocupação), lugares (bairros e distritos), logradouros (a lista numerada vira 380 itens com o campo Tipo), datas e fatos (mês e dia viram campos) e, por fim, obras e instituições.
4. Posts que são artigos longos continuam como posts ou páginas; apenas receberão tema, período e fontes.
5. Criar redirecionamentos 301 das antigas categorias (`/categoria/...`) para os novos arquivos, com um plugin de redirecionamento, para não perder buscas do Google.
6. Substituir os botões do AddToAny pelos links nativos do tema e remover o plugin. Manter o All in One SEO.
7. Contador de visitantes, previsão do tempo e publicidade ficam fora do tema por padrão (carregam scripts de terceiros). Se forem necessários, adicione-os como widgets na barra lateral, com aviso de privacidade.

## 7. Extensão e manutenção

Cores, fontes e espaços: edite os tokens (`assets/css/tokens.css`) em um tema filho. Novo tipo de conteúdo: no plugin HBV Core, acrescente uma entrada em `hbv_post_type_defs()` (`includes/post-types.php`) e seus campos em `hbv_fields_for()` (`includes/meta.php`); no tema, `single-hbv.php` e `archive-hbv.php` passam a atendê-lo. Nova taxonomia: `hbv_taxonomy_defs()` em `includes/taxonomies.php` do plugin. Novo padrão de bloco: `inc/patterns.php` do tema. Como o modelo fica no plugin, trocar de tema não esconde o conteúdo do painel. Um tipo que não deve aparecer nas listagens do tema, como as normas, é registrado à parte e fica fora de `hbv_cpts()`. Sem o plugin, `inc/compat-fallbacks.php` (carregado por `inc/compat.php`) define substitutos neutros para `hbv_post_type_defs()`, `hbv_cpts()`, `hbv_fields_for()` e `hbv_month_names()`.

### Tema, ícones e barra inferior

- **Tema claro e escuro:** o seletor aparece no cabeçalho (computador) e no painel "Menu" (celular). Um script curto em `functions.php` (`hbv_theme_init_script`) aplica a escolha guardada antes da pintura. Sem JavaScript o site segue o tema do aparelho.
- **Ícones:** todos em `inc/icons.php` (`hbv_icon_paths()`). Para um ícone novo, acrescente o caminho SVG (grade de 24 px, traço) e use `hbv_icon( 'nome' )`. O ícone de cada seção vem do endereço (slug) da página; o filtro `hbv_section_icons` ajusta ou acrescenta seções.
- **Barra inferior:** itens definidos em `template-parts/tabbar.php`, ajustáveis pelo filtro `hbv_tabbar_items`. "Linha do tempo" (página `linha-do-tempo`) e "Mapa" (página com o endereço `mapa`) só aparecem se a página existir. As seções do painel vêm do menu principal (primeiro nível).
- **Compartilhar no X:** link simples em `hbv_share_links()` (`x.com/intent/post`), sem script de terceiros.

## 8. Lista de verificação antes de publicar

Contraste e foco por teclado em todas as páginas; menu por toque no celular (barra inferior e painel "Menu", com o botão de tema); busca retornando todos os tipos; índice A–Z com 550 itens rápido (carrega em uma página); legendas e texto alternativo nas fotos; fontes citadas no texto dos conteúdos novos (obras e normas publicadas, para entrarem nas Referências); imagens em largura máxima de 1600 px; cabeçalhos de segurança e HTTPS no servidor; teste de impressão de um artigo longo; política de privacidade e página Direitos Autorais publicadas.

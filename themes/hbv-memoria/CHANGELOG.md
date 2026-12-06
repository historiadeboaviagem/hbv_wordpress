# Changelog

Formato baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/). Versões em
[SemVer](https://semver.org/lang/pt-BR/).

## [Não lançado]

### Corrigido
- A legenda da foto que o tema tira do corpo por ser a imagem destacada não some mais: quando o
  anexo não tem legenda, a figura destacada usa a que o texto trazia (versão do tema 1.6.2).
- O sumário "Neste artigo" não lista mais "Como citar esta página", que é o título da janela do
  botão Citar (versão do tema 1.6.1).

### Adicionado
- Estilo para a marcação de citação que o plugin HBV Core 0.8.0 já gera (versão do tema 1.6.0),
  só com tokens semânticos, nos temas claro e escuro:
  - `.hbv-referencias`: seção Referências (ABNT, sem número, recuo deslocado e filete duplo, como
    `.hbv-fontes`);
  - página da norma jurídica: `.hbv-norma-citacao-completa`, `.hbv-norma-ementa` (fundo
    informativo e §, como o Texto de lei) e `.hbv-norma-links` (alvos de 44 px);
  - listas "Citada em" (`.hbv-norma-citada-em`, `.hbv-obra-citada-em`) em grade, com filete de destaque;
  - Como citar: `.hbv-citar`, `.hbv-como-citar`, `.hbv-citar-formato`, `.hbv-citar-texto` e a
    janela `.hbv-citar-dialog`, com botões "Copiar" e "Fechar" no estilo fantasma.
- Impressão: o botão Citar, a janela e os botões "Copiar" ficam ocultos.
- Demonstração dos novos componentes em `docs/hbv-memoria/design-system.html`.
- Estilo das seções "Citados neste texto" e "Citado em" (`.hbv-citados`).
- Autoria da obra com link para a biografia do autor.
- Bloco "Instituições fundadas em [mês]" na página inicial e no mês de "Datas e fatos"; só aparece
  quando há instituição com mês de fundação.
- A ficha de instituição mostra a fundação completa ou parcial, com link para o fato apontado, e a
  lista de sites.

### Mudado
- Painel "Menu" do celular: os atalhos "Índices do acervo" só aparecem quando não há menu principal
  atribuído; com menu, repetiam os itens de "Seções".

### Corrigido
- `button.hbv-btn--ghost` (como o botão Citar) saía preenchido, porque `button.hbv-btn` vencia
  `.hbv-btn--ghost` na especificidade. Links com a classe não mudam.
- Em "Citados neste texto" e "Citado em", o título e a lista não herdam mais o filete e o recuo
  do texto.
- "Lei de denominação" e "Lei ou decreto" mostravam o nome da própria página quando o campo
  guardava o texto da lei em vez de uma norma. Agora mostram o texto.
- Uma imagem ou um rascunho com o endereço de uma página (por exemplo `mapa`) não cria mais botão
  nem link para ela, e a "Estrutura inicial HBV" não o toma pela página.
- CSS e JavaScript alterados chegam ao navegador sem esperar o cache vencer: o `?ver=` passa a
  incluir a data de modificação do arquivo.

## [1.3.0] - 2026-11-30

Aprovado no canvas de design de 11/11/2026.

### Adicionado
- Seletor de tema (`.hbv-theme`): automático, claro e escuro, no cabeçalho e no painel "Menu". A escolha fica no `localStorage`; um script curto no `<head>` a aplica antes da pintura.
- Ícones SVG próprios (`inc/icons.php`, `hbv_icon()`), com ícone nos cartões de seção (`.hbv-card__icon`) e filtro `hbv_section_icons`.
- Barra de navegação inferior no celular (`.hbv-tabbar`, `template-parts/tabbar.php`) e painel "Menu" (`.hbv-sheet`) com as seções, o seletor de tema e links de rodapé. Filtro `hbv_tabbar_items`.
- Cards de números do acervo na home (`.hbv-statcards`, `.hbv-statcard`): biografias, logradouros, lugares, datas e fatos e momentos, com a contagem do WordPress.
- Link de compartilhamento no X em `hbv_share_links()`.
- Demonstrações dos novos componentes em `docs/design-system.html`.

### Mudado
- Abaixo de 64 rem, com JavaScript, a barra de menu escura do topo deixa de aparecer; as seções ficam no painel "Menu" da barra inferior.
- A faixa de números do hero (`.hbv-stats`) foi substituída pela seção "O acervo em números".
- O botão "voltar ao topo" sobe acima da barra inferior no celular.
- Impressão oculta a barra inferior, o painel e o seletor de tema.

### Corrigido
- Celular sem JavaScript: os itens do menu ficam visíveis no topo, sem botões "Menu" que não funcionam.
- A barra flutuante do plugin AddToAny não cobre mais a barra inferior.
- Com o painel "Menu" aberto, a tecla Tab entra no painel.

### Removido
- Estilo `.hbv-stats`, sem uso após a troca pelos cards de números.

## [1.2.1] - 2026-11-12

### Corrigido
- A ficha não repete dia, mês e ano separados (`*_dia`, `*_mes`, `*_ano`): esses campos servem às
  consultas, e a ficha mostra o campo de texto. Datas "DD/MM/AAAA" aparecem por extenso
  ("3 de dezembro de 1890").

## [1.2.0] - 2026-11-12

### Adicionado
- Arquivo de um mês (`/datas-e-fatos/?hbv_mes=N`): abertura no padrão "As informações básicas"
  (option `hbv_meses`), seções "Nasceram em <mês>" e "Morreram em <mês>" (biografias agrupadas por
  dia) e bibliografia do mês. Requer o plugin HBV Core 0.4.0 ou superior.
- Home: "Nasceram neste dia", com até seis biografias e o link "Ver o mês completo".
- Componentes `.hbv-dia--mes`, `.hbv-mes-abertura`, `.hbv-aniversarios` e `.hbv-aniv*`
  (style.css, docs/design-system.html e docs/DESIGN-SYSTEM.md).
- `template-parts/aniversarios.php`, `hbv_get_mes_info()` e `hbv_get_pessoas_por_data()`.

### Corrigido
- O calendário de fatos escondia os fatos sem `hbv_dia` (por exemplo as campanhas de cada mês).
  Agora eles aparecem no início do mês, com o selo "mês" e o texto "Ao longo de <mês>".

### Mudado
- Na visão de um mês, o título da lista de fatos passa a "Datas e fatos de <mês>".

## [1.1.0] - 2026-11-11

### Mudado
- Tipos de conteúdo, taxonomias, termos padrão e campos da ficha saíram do tema e foram para o
  plugin **HBV Core** (`renpv/hbv-core`, versão 0.1.0). Arquivos removidos: `inc/post-types.php`,
  `inc/taxonomies.php` e `inc/meta.php`. Comportamento e endereços não mudam.
- "Estrutura inicial HBV" pede o plugin ativo antes de criar páginas, termos e menu.

### Adicionado
- `inc/compat.php` e `inc/compat-fallbacks.php`: sem o plugin, o tema funciona como tema de blog,
  com substitutos neutros e um aviso no painel.

### Atualização
- Atualize o tema para 1.1.0 **antes** de ativar o HBV Core. Com o tema 1.0.x ativo, o plugin
  não carrega e avisa no painel.

## [1.0.0] - 2026-11-09

### Adicionado
- Versão inicial do tema, a partir do Design System "História de Boa Viagem — Memória".

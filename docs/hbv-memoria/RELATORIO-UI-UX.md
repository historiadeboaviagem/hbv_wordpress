# Relatório de Inspeção UI/UX — `themes/hbv-memoria`

- **Data:** 2026-12-03
- **Alvo:** `themes/hbv-memoria` (`http://localhost:8088/`)
- **Método:** `dual-agent` (Assessment A: revisão heurística e visual em 19 screenshots `1440x900` e `390x844` · Assessment B: `impeccable detect --json` + auditoria HTTP/HTML em 8 URLs)
- **Snapshot Impeccable:** `.impeccable/critique/2026-12-04T00-47-08Z__themes-hbv-memoria.md`

---

## 1. Design Health Score (Heurísticas de Nielsen)

| # | Heurística | Nota | Principal Problema (e caminho para o próximo ponto) |
|---|---|---:|---|
| 1 | Visibilidade do status do sistema | **2/4** | Busca mostra 1 item/página em 2.847 páginas; abas e paginação ativas ficam apagadas no modo escuro (`F2, F8 -> 3`; `F16 -> 4`) |
| 2 | Correspondência sistema / mundo real | **3/4** | Autoria e datas ausentes em CPTs, pingbacks técnicos misturados a comentários e prefixo editorial vazando (`F7, F15, F17 -> 4`) |
| 3 | Controle e liberdade do usuário | **2/4** | Submenus (níveis 2–4) completamente inacessíveis no menu mobile (`F1 -> 3`; `F17, F18 -> 4`) |
| 4 | Consistência e padrões | **2/4** | Repetição Header/Hero, foto duplicada, overflow horizontal em URLs, texto justificado no mobile e `alt=""` vazio (`F3, F5, F6, F8, F19, F23 -> 3`; `F4, F9, F11, F14, F20, F21, F22 -> 4`) |
| 5 | Prevenção de erros | **2/4** | Alvos de toque `< 44 px` em abas, paginação, compartilhamento e listas; filtro sem estado vazio orientado (`F14, F16 -> 3`; `F2 -> 4`) |
| 6 | Reconhecimento em vez de memorização | **2/4** | Listas de 946 biografias e 463 logradouros perdem índice/filtro ao rolar; menu mobile sem hierarquia (`F1, F10 -> 3`; `F12, F13, F18, F21 -> 4`) |
| 7 | Flexibilidade e eficiência de uso | **2/4** | Busca sem filtro por tipo de conteúdo e apenas 1 card/página; artigos longos sem sumário (`F2, F10 -> 3`; `F13 -> 4`) |
| 8 | Design estético e minimalista | **2/4** | Duplicação na primeira dobra da home, sidebar com widgets quebrados/vazios e texto justificado com "rios" no mobile (`F3, F5, F9, F19 -> 3`; `F4, F11, F15, F20, F24 -> 4`) |
| 9 | Recuperação de erros | **3/4** | Página 404 bem resolvida, mas filtro de listas zera a tela sem orientação nem botão de limpar (`F16 -> 4`) |
| 10 | Ajuda e documentação | **2/4** | Ausência de atribuição/data nos CPTs, bloqueio de login na contribuição e fotos históricas sem `alt` (`F7, F17, F23 -> 3`; `F18 -> 4`) |
| **Total** | | **22/40** | **Acceptable (Melhorias significativas necessárias)** |

---

## 2. Veredito de Especificidade e Evidências Automatizadas

### Avaliação de design (Assessment A)
Parcialmente autoral na fundação, mas diluída e comprometida na execução ao vivo. Os tokens territoriais (`terra`, `couro`, `areia`, `acude`, `caatinga`, `ocre`), as pilhas tipográficas do sistema sem dependências externas e as estruturas documentais (transcrições de leis com `§`, momentos históricos, calendário mensal e índice A–Z) pertencem claramente ao *História de Boa Viagem*. Contudo, na tela renderizada, o Hero marrom vazio e desalinhado duplica o cabeçalho, as biografias exibem fotos repetidas e widgets legados quebrados, e a assinatura do historiador **Eliel Rafael da Silva Júnior** desaparece nas fichas de CPT (`single-hbv.php`) e no rodapé (`footer.php`).

### Varredura determinística (Assessment B)
- **Código-fonte (`themes/hbv-memoria`):** `0` achados em 4 arquivos `.css`/`.js` escaneados por regex (templates `.php` não são escaneados estaticamente).
- **URLs ao vivo (`1440x900` e `390x844` em 7 páginas HTTP `200`; `/pagina-inexistente-404/` ignorada pelo detector por retornar `404`):** **80 achados em desktop** (`49` primários, `31` advisories) e **289 em mobile** (`241` primários, `48` advisories).
- **Convergência A + B:** overflow horizontal de URLs longas em mobile (`+67 px` a `+245 px` em 4 elementos, `F6`) e duplicação da imagem destacada em biografias e artigos (`F5`).
- **Achados extras capturados pela varredura técnica:**
  - `justified-text`: **228 blocos** com `style="text-align: justify;"` legado em `390x844` sem `hyphens: auto` (`F19`).
  - `line-length`: **39 parágrafos** em desktop com `~85–87` caracteres/linha (`F20`).
  - `skipped-heading`: salto `h1 → h3` na busca e em `"Como citar esta página"` sem `<h2>` prévio (`F21`).
  - `low-contrast`: `3.4:1` nas letras inativas do índice A–Z (`#8a7f74` sobre `#f5efe2`, `F22`).
  - **Imagens:** **100% das fotos históricas editoriais inspecionadas** (`7` na biografia + `13` no artigo histórico) têm `alt=""` vazio (`F23`).
  - `straggler`: palavra `"fotos!"` órfã na 2ª linha de `p.hbv-brand__tagline` em todas as 7 páginas mobile (`F24`).
- **Falsos positivos descartados:** `cream-palette` (14 ocorrências — `#f5efe2` é a paleta territorial intencional *Areia*), `first-viewport-column-overflow` na busca desktop (layout esperado de resultados + sidebar) e `hero-eyebrow-chip` / `kicker-above-heading` (borda subjetiva; *"Sertão Central do Ceará"* tem função geográfica real).
- **Assets locais:** `0` erros 404/500 em CSS, JS e imagens em todas as 8 URLs.

---

## 3. Pontos Fortes a Preservar

1. **Tokens territoriais e leveza sem terceiros (`assets/css/tokens.css`, `functions.php`):** Zero fontes externas ou rastreadores, script anti-FOUC no `<head>`, `@media print` dedicada e `0` assets quebrados.
2. **Página 404 acolhedora e útil (`404.php`):** Linguagem clara em `pt-BR`, campo de busca imediato e atalhos para os 6 tipos de conteúdo do acervo.
3. **Filtro instantâneo tolerante a acentos (`assets/js/main.js:136-162`):** Normalização `NFD` agiliza encontrar sobrenomes e ruas cearenses no celular.
4. **Base semântica documental (`inc/template-tags.php`, `style.css`):** Datas por extenso, `tabular-nums`, citações estilizadas e diferenciação visual para textos de lei (`§`).

---

## 4. Red Flags por Persona

- **Jordan (Primeira Visita):** Duas caixas de busca idênticas na home (`F3`), 3 ícones de tema sem texto no topo (`F18`), 1 resultado por página em 2.847 páginas na busca (`F2`) e aba ativa `Dez` apagada no modo escuro (`F8`).
- **Sam (Teclado / Leitor de Tela):** Submenus inacessíveis no mobile (`F1`), "Copiar link" sem anúncio `aria-live` (`F16`), 100% das fotos históricas com `alt=""` (`F23`), saltos `h1 → h3` (`F21`), alvos `< 44 px` (`F14`) e URLs vazando em zoom (`F6`).
- **Casey (Mobile com uma mão):** Primeira dobra gasta em duplicação (`F3`), `#hbv-sheet` sem botão "Fechar" nem submenus (`F1`, `F18`), 433 ruas sem salto rápido nem filtro sticky em `logradouros` (`F10`) e links de lista muito próximos (`< 32 px`, `F14`).
- **Dona Maria / Neto (Morador buscando parente/rua no celular):** Biografia com foto duplicada (`F5`) e URL vazando da tela (`F6`), 6 `Pingback:` técnicos no lugar de comentários reais (`F17`) e exigência de login ao tentar contribuir (`F17`).
- **Prof. Carlos / Estudante (Pesquisador citando fonte documental):** Busca com 1 item/página sem filtro por tipo (`F2`), falta de autor e data em `single-hbv.php` (`F7`), artigos longos sem sumário (`F13`) e sidebar com widgets quebrados/vazios (`F9`).

---

## 5. Catálogo Completo de Achados (`F1`–`F24`)

Total: **24 achados** (`2` P0 · `10` P1 · `10` P2 · `2` P3).

| ID | P | H | Onde | Problema | Correção |
|---|---|---|---|---|---|
| F1 | P0 | H3 | `template-parts/tabbar.php:52-63`, `style.css:840-843` | Submenus (níveis 2–4) somem no menu mobile `#hbv-sheet` | Renderizar acordeões expansíveis com `aria-expanded` e atalhos diretos aos índices no topo do sheet |
| F2 | P0 | H7 | `functions.php:267-269`, `search.php:19-46` | Busca mostra 1 resultado/página em 2.847 páginas, sem filtro por tipo | Definir `posts_per_page` (`12`–`18`) em `hbv_pre_get_posts()` e adicionar abas por `post_type` |
| F3 | P1 | H8 | `header.php:24-39`, `front-page.php:19-28` | Cabeçalho e Hero repetem título, lema e busca na home (~85% da 1ª dobra mobile) | Ocultar busca do header na front-page e dar papel editorial próprio com foto histórica ao Hero |
| F4 | P1 | H4 | `front-page.php:20`, `style.css:119-124, 338` | `.hbv-container.hbv-hero__inner` desalinha Hero ~200 px à direita no desktop | Separar `<div class="hbv-container"><div class="hbv-hero__inner">` |
| F5 | P1 | H4 | `single-hbv.php:48-55`, `single.php:30-37`, `style.css:425-445` | Foto destacada duplicada no corpo e `blockquote` colidindo com `.alignleft` | Adicionar `clear: both` em `blockquote` e suprimir thumbnail quando a imagem já abre o corpo |
| F6 | P1 | H4 | `style.css:404-457, 552-555` | URLs longas causam overflow horizontal (`+67 px` a `+245 px`) em mobile | Aplicar `overflow-wrap: anywhere` em `.hbv-prose`, `blockquote` e `.hbv-fontes` |
| F7 | P1 | H2 | `single-hbv.php:26-35`, `footer.php:34-37` | Falta autor/data nos CPTs e crédito a Eliel Rafael da Silva Júnior no rodapé | Exibir `hbv_posted_on()` em `single-hbv.php` e explicitar autoria no `footer.php` |
| F8 | P1 | H1 | `style.css:670, 738`, `tokens.css:145, 171` | Abas e paginação ativas ficam apagadas/invertidas no modo escuro | Usar `--hbv-accent` + `--hbv-on-accent` (ou tokens dedicados) no estado ativo |
| F9 | P1 | H8 | `sidebar.php:12-15`, `style.css:766-775` | Sidebar com bloco branco quebrado no dark mode, widgets vazios, menu de 18 links e contador | Proteger `.hbv-sidebar` via CSS (ocultar widgets vazios, neutralizar fundos brancos hardcoded no tema) |
| F10 | P1 | H6 | `archive-hbv_pessoa.php:36-54`, `archive-hbv_logradouro.php:46-65` | Listas com 946 biografias / 463 logradouros sem barra sticky nem salto por tipo | Tornar filtro + A–Z sticky, adicionar chips `Avenidas · Ruas · Travessas` e ajustar grade A–Z |
| F19 | P1 | H8 | `style.css:404-410` (conteúdo legado) | 228 parágrafos com `text-align: justify` sem hifenização no mobile geram rios | Forçar `text-align: start !important` (ou `hyphens: auto`) em `.hbv-prose` abaixo de `48rem` |
| F23 | P1 | H10 | Fotos em `single-hbv.php`, `single.php`, `page.php` | 100% das fotos editoriais inspecionadas (20 imagens) têm `alt=""` vazio | Aplicar fallback acessível de `alt` no tema (via filtro de renderização/template, usando legenda ou título do anexo/registro) |
| F11 | P2 | H4 | `single-hbv.php:105`, `style.css:572-587` | Retratos decapitados em "Veja também" e placeholders brancos no dark mode | Passar `variant => 'pessoa'`, usar `object-position: center 20%` e criar fallback SVG temático |
| F12 | P2 | H6 | `header.php:47-60`, `style.css:279-309` | Menu desktop sobrecarregado (8 itens de topo com dropdown) e falso ativo em `A Saúde` | Consolidar em ≤5 entradas alinhadas aos pilares do acervo e revisar classes `current-menu-item` |
| F13 | P2 | H7 | `single.php:41-46`, `style.css:356-358` | Artigos históricos longos sem sumário (TOC) nem tempo estimado de leitura | Gerar sumário automático (`<details>` no mobile, sticky na sidebar desktop) + tempo de leitura |
| F14 | P2 | H5 | `style.css:658-753` | Alvos de toque `< 44 px` (40 px em abas/paginação/share; ~28–32 px em listas) | Elevar `min-width`/`min-height` para `2.75rem` (44 px) e ampliar padding vertical das listas no mobile |
| F15 | P2 | H8 | `template-parts/card.php:55`, `front-page.php:283-290` | Excertos repetem `"AS INFORMAÇÕES BÁSICAS:"` e `FALE CONOSCO` aparece nos recentes | Filtrar prefixo em `get_the_excerpt` e excluir páginas utilitárias de "Publicados recentemente" |
| F16 | P2 | H9 | `assets/js/main.js:140-179` | Filtro sem estado vazio orientado nem botão limpar; "Copiar link" sem `aria-live` | Exibir `.hbv-empty` com botão "Limpar filtro" quando `shown === 0` e anunciar cópia via `aria-live="polite"` |
| F17 | P2 | H2 | `comments.php:16-56` | 6 `Pingback:` técnicos misturados aos comentários e login obrigatório para contribuir | Separar `type => 'comment'` de pingbacks ("Citado em outros registros") e oferecer canal sem login |
| F20 | P2 | H8 | `assets/css/tokens.css:86, 120` | 39 parágrafos em desktop excedem 80 caracteres/linha (`~85–87`) | Ajustar `--hbv-prose` para `~38rem–40rem` (ou `65ch–70ch`) para manter 60–75 chars/linha |
| F21 | P2 | H4 | `template-parts/card.php:53`, `search.php`, `single-hbv.php` | Salto `h1 → h3` na busca e em "Como citar esta página" sem `<h2>` prévio | Tornar o nível de heading configurável em `card.php` (`h2` na busca) e usar `<h2>` em "Como citar" |
| F22 | P2 | H4 | `style.css:671` | Letras inativas do índice A–Z com contraste `3.4:1` (`#8a7f74` em `#f5efe2`) sem `aria-disabled` | Escurecer para `--hbv-pedra-600` (`#6a6057`) e adicionar `aria-disabled="true"` |
| F18 | P3 | H6 | `header.php:38`, `tabbar.php:98-126`, `archive-hbv_fato.php:55-60`, `404.php` | Tema icon-only no header, `#hbv-sheet` sem scrim/fechar, foto do mês colada e rodapé flutuante na 404 | Flex column em `body` (sticky footer), botão Fechar + backdrop no sheet, margem na foto e rótulo no tema |
| F24 | P3 | H8 | `style.css` (`p.hbv-brand__tagline`) | Palavra órfã `"fotos!"` isolada na 2ª linha no mobile em todas as 7 páginas | Aplicar `text-wrap: balance` em `.hbv-brand__tagline` |

---

## 6. Plano de Execução Priorizado (Decisões Registradas)

- **Ordem das frentes:** **C → A → B**
- **Fase 1 (escopo imediato):** Todos os **12 achados P0 + P1** (`F3`, `F4`, `F8`, `F9`, `F1`, `F2`, `F10`, `F5`, `F6`, `F19`, `F7`, `F23`)
- **Fase 2 (rodada seguinte):** Os **12 achados P2 + P3** (`F11`–`F18`, `F20`–`F22`, `F24`)
- **Restrição ativa:** Atuar **exclusivamente no tema `themes/hbv-memoria/`** (sem alterar widgets no painel WordPress, conteúdo migrado no banco ou o plugin `hbv-core`).

### Sequência Recomendada — Fase 1 (P0 + P1, somente tema `hbv-memoria`)

1. **[Frente C · P1] `/impeccable distill` + `/impeccable layout` (`F3`, `F4`):** Separar `.hbv-container` e `.hbv-hero__inner` em `front-page.php`, ocultar a busca duplicada do header na home e eliminar a redundância da primeira dobra.
2. **[Frente C · P1] `/impeccable colorize` + `/impeccable harden` (`F8`, `F9`):** Corrigir o destaque do estado ativo em `.hbv-tabs` e `.page-numbers.current` no modo escuro (`tokens.css`/`style.css`) e aplicar blindagem defensiva via CSS em `.hbv-sidebar` (esconder widgets vazios e neutralizar fundos brancos hardcoded sem mexer nos widgets do painel).
3. **[Frente A · P0/P1] `/impeccable adapt` + `/impeccable layout` (`F1`, `F2`, `F10`):** Reconstruir `#hbv-sheet` em `template-parts/tabbar.php` com acordeões para submenus (níveis 2–4) e atalhos diretos aos índices; corrigir `posts_per_page` da busca em `functions.php` e adicionar abas de filtro por tipo em `search.php`; tornar barra de filtro + índice sticky em `archive-hbv_pessoa.php` e `archive-hbv_logradouro.php` com chips de salto rápido (`Avenidas · Ruas · Travessas`).
4. **[Frente B · P1] `/impeccable harden` + `/impeccable clarify` (`F5`, `F6`, `F19`, `F7`, `F23`):** Evitar duplicação da imagem destacada em `single-hbv.php`/`single.php` + `clear: both` em `blockquote`; aplicar `overflow-wrap: anywhere` e neutralizar `text-align: justify` no mobile via `style.css`; adicionar `hbv_posted_on()` em `single-hbv.php` e crédito a Eliel Rafael da Silva Júnior em `footer.php`; adicionar filtro no tema para preencher `alt` de fallback em imagens editoriais vazias usando legenda/título.
5. **[Fechamento Fase 1] `/impeccable polish`:** Revisão final em desktop (`1440x900`) e mobile (`390x844`) nos modos claro e escuro + nova rodada de `/impeccable critique` para medir a evolução do score.


---

## 7. Reavaliação Pós-Merge (PRs #6–#9) e Fechamento

- **Data:** 2026-12-04 (`main` em `6a24481`)
- **Snapshot Impeccable:** `.impeccable/critique/2026-12-04T04-19-12Z__themes-hbv-memoria.md`
- **Evolução da nota:** **`22/40` → `27/40` (+5 pontos; 0 achados P0)**

### Verificação Automatizada (7 URLs em `1440x900` e `390x844`)
- `justified-text`: `228 → 0`
- `line-length`: `39 → 0`
- `text-overflow`: `4 → 0`
- `low-contrast`: `2 → 0`
- `hero-eyebrow-chip` / `kicker-above-heading`: `2 → 0`
- `first-viewport-column-overflow`: `1 → 0`
- Imagens editoriais com `alt=""`: `20 → 0` (`41/41` imagens com `alt` preenchido)
- Assets locais quebrados: `0` em `64` referências

### Correções Finais Aplicadas no PR de Fechamento (`fix/ui-reaval-e-hbv-core`)
- **`hbv-core` (`includes/citacao-formatos.php`):** título do modal `"Como citar esta página"` ajustado de `<h3>` para `<h2>`.
- **Hierarquia de cabeçalhos (`comments.php`):** `comment_form()` agora usa `<h2>` (`title_reply_before`/`title_reply_after`), zerando o último `skipped-heading` do site (`1 → 0`), com `aria-label` condicional na `<section id="comments">` quando não há comentários reais e remoção do prefixo técnico `"Pingback:"` e sufixo `"| História de Boa Viagem"`.
- **Sumário automático (`assets/js/main.js`):** seletor corrigido de `article .hbv-prose` para `article div.hbv-prose`, ativando o sumário e o tempo de leitura em artigos e biografias com imagem destacada.
- **Menu ativo na home (`functions.php`):** guarda em `nav_menu_css_class` e `nav_menu_link_attributes` impedindo que subitens placeholder apontando para `/` marquem `A Saúde` como ativa na página inicial.
- **Acessibilidade modal do painel mobile (`tabbar.php`, `main.js`):** `#hbv-sheet` promovido para `role="dialog" aria-modal="true"` com gerenciamento de foco, focus trap e bloqueio de scroll ao fundo.
- **Busca e mobile (`search.php`, `style.css`):** aba `Páginas` adicionada, atalho *"Ver resultados em todos os tipos"* no estado vazio filtrado, `align-items: start` na grade de busca, fade lateral indicando rolagem na barra A–Z mobile e alvos de toque `≥ 44 px` em breadcrumbs, badges, meta e rodapé (`@media (pointer: coarse)`).

### Checklist Manual Restante (Painel WordPress — banco de dados)
1. **Aparência → Menus (`Menu principal`):** corrigir os subitens *Rede Pública* e *Rede Privada* (sob *A Saúde*) para apontarem para suas páginas reais (ou `#` se forem agrupadores) e consolidar os 8 itens de topo em 5–6 entradas principais.
2. **Aparência → Widgets (`Barra lateral`):** remover os widgets legados (AdSense, *Previsão do Tempo*, contador *Usuários* e o menu redundante de 19 links) para ativar o fallback limpo do tema (*Temas*, *Períodos*, *Mais recentes*).
3. **Aparência → Personalizar → Imagem de cabeçalho:** selecionar uma fotografia histórica real de Boa Viagem para o Hero da página inicial.

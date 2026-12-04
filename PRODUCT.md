# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Moradores e descendentes de Boa Viagem (CE):** buscam parentes, ruas, bairros, datas e fatos locais, frequentemente pelo celular.
- **Estudantes e professores da rede local:** consultam artigos históricos longos, linha do tempo, biografias e dados cívicos para estudo e aula.
- **Pesquisadores e jornalistas:** precisam de fonte citável com referências documentais, transcrições de leis e bibliografia estruturada.
- **Visitantes e gestores públicos:** consultam informações cívicas, divisão administrativa, saúde, turismo, hospedagem e instituições locais.
- **Equipe editorial e revisora (painel WordPress):** revisa e consolida registros migrados por meio do papel "Revisor(a) de conteúdo" (`hbv_revisar`).

## Product Purpose

**História de Boa Viagem** (`historiadeboaviagem.com.br`) é o acervo digital de história local do Município de Boa Viagem, no Sertão Central do Ceará, sob o lema *"A história do Município de Boa Viagem em fatos e fotos"*. É um projeto autoral e de pesquisa assinado pelo historiador **Eliel Rafael da Silva Júnior**.

O site cumpre quatro funções simultâneas:
1. **Enciclopédia da cidade:** quem foi quem, onde fica o quê e a origem de cada nome.
2. **Narrativa histórica:** história do município organizada em sete momentos (de 1743 aos dias atuais).
3. **Registro cívico:** símbolos municipais, governantes, leis, decretos e divisão administrativa.
4. **Guia local:** saúde, educação, turismo, hospedagem, clubes e instituições.

Sucesso significa oferecer leitura longa confortável (especialmente em dispositivos móveis), busca e índices confiáveis sobre o acervo estruturado e citabilidade clara das fontes documentais.

## Positioning

Acervo autoral e documental dedicado exclusivamente à memória de Boa Viagem (CE), sustentado por pesquisa histórica primária (livros, jornais, leis, decretos e fotografias antigas legendadas) e estruturado em tipos de conteúdo relacionáveis (biografias, lugares hierárquicos, logradouros, datas e fatos, obras e instituições) — não um portal genérico de notícias nem um diretório comercial.

## Operating Context

- **Arquitetura WordPress separada em plugin + tema:** o plugin `hbv-core` detém o modelo de dados (CPTs, taxonomias, metadados e migração) e o tema clássico `hbv-memoria` apresenta o acervo, garantindo que trocas de tema não escondam dados no painel.
- **Estrutura editorial preservada:** abertura *"As informações básicas"*, seções numeradas por período histórico, citações extensas no formato `(AUTOR, ano: p. X)`, transcrições de leis e decretos entre aspas com número e data, fotografias históricas com legenda curta, ficha técnica e bibliografia numerada.
- **Fluxo de migração e revisão:** conversão incremental do acervo legado via WP-CLI (`wp hbv migracao ...`) com redirecionamentos 301 e fila de revisão editorial (`wp hbv revisao`) no painel.
- **Ambiente e deploy:** repositório público cuja raiz mapeia diretamente para `wp-content/` do WordPress (`WordPress 6.4+`, `PHP 7.4+`; referência local/produção em WordPress 7.1 e PHP 8.3 via `hbv-local` em Docker).

## Capabilities and Constraints

- **Tipos de conteúdo estruturados (`hbv-core`):** `hbv_pessoa` (`/biografias/`, ~550 nomes), `hbv_lugar` (`/lugares/`, hierárquico), `hbv_logradouro` (`/logradouros/`, ~380 vias), `hbv_fato` (`/datas-e-fatos/`, calendário mensal), `hbv_obra` (`/obras/`), `hbv_instituicao` (`/instituicoes/`), além de posts e páginas com taxonomias de Tema (`hbv_tema`), Período histórico (`hbv_periodo`) e campo Fontes e bibliografia (`hbv_fontes`).
- **Funcionalidades planejadas (roadmap do `hbv-core`):** compartilhamento/Open Graph, bloco "como citar", dados estruturados, kit de divulgação, "Hoje na história", relacionamentos entre registros, canal "contribua", mapa e contagem de visitas sem rastreio.
- **Privacidade e desempenho:** evitar carregamento de fontes, scripts e contadores de terceiros; compartilhamento por links diretos acionados apenas ao clique; preferência de modo claro/escuro mantida apenas em `localStorage`; apenas URLs internas em HTTPS do próprio site.
- **Restrições técnicas do repositório:** não criar na raiz arquivos ou pastas reservados do WordPress (`index.php`, `uploads/`, `languages/`, `mu-plugins/`, `.htaccess`, etc.); qualquer nova pasta fora de `plugins/hbv-core/` e `themes/hbv-memoria/` exige `.htaccess` com `Require all denied`; manter compatibilidade de assinatura entre `hbv-core` e `hbv-memoria` (`themes/hbv-memoria/inc/compat-fallbacks.php`) e preservar o slug de pasta `hbv-memoria`.
- **Decisões em aberto:** política de publicidade/monetização no novo tema e configuração de deploy automatizado ainda não definidas.

## Brand Commitments

- **Nome e lema:** *História de Boa Viagem* — *"A história do Município de Boa Viagem em fatos e fotos"*.
- **Direitos autorais e autoria:** preservar explicitamente os direitos autorais e a atribuição ao historiador **Eliel Rafael da Silva Júnior** e às fontes documentais citadas em todo o acervo.
- **Idioma e tom:** português do Brasil (`pt-BR`), registro documental, claro, respeitoso e verificável.

## Evidence on Hand

- Documentação de produto e acervo: `docs/hbv-memoria/RESUMO-DO-SITE.md`, `docs/hbv-memoria/GUIA-DO-TEMPLATE.md`, `docs/hbv-memoria/DESIGN-SYSTEM.md`.
- Documentação técnica e de migração: `plugins/hbv-core/README.md`, `docs/hbv-core/MIGRADOR.md`, `docs/hbv-core/REVISAO.md`, `themes/hbv-memoria/readme.txt`.
- Acervo real publicado em `https://www.historiadeboaviagem.com.br/` (fotografias históricas legendadas, textos autorais, leis, listas de logradouros, biografias e calendário de datas e fatos).
- **Ausências que não devem ser fabricadas:** não inventar depoimentos de leitores, métricas de audiência, citações históricas, datas, leis ou créditos fotográficos fora do acervo real.

## Product Principles

1. **Leitura e busca acima de adorno:** conforto na leitura de textos longos no celular, índices confiáveis e busca eficaz têm prioridade sobre efeitos visuais.
2. **Citabilidade e rigor documental:** autoria, fontes primárias, datas, números de leis e bibliografia devem permanecer claros, rastreáveis e atribuídos.
3. **Longevidade dos dados:** o modelo de conteúdo pertence ao plugin `hbv-core`, independente da camada visual do tema.
4. **Privacidade e leveza por padrão:** zero rastreamento ou dependências externas de terceiros desnecessárias.
5. **Acessibilidade inclusiva:** navegação funcional por toque e teclado e legibilidade sustentada para todos os públicos do município.

## Accessibility & Inclusion

- **Padrão de referência:** WCAG 2.1 nível AA como meta prática.
- **Requisitos confirmados:** contraste mínimo de 4,5:1 para texto, navegação completa por teclado e toque (alvos de toque de pelo menos 44 px), layout fluido focado em leitura longa confortável no celular, suporte a modo claro/escuro e impressão.

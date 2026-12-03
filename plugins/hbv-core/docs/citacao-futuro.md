# Citação: próximas etapas

Registro do que ficou fora da primeira versão do modal "Citar" e do botão "Citar obra".

## Formatos de citação
- Já implementados: ABNT NBR 6023 e APA 7.
- Para implementar: MLA; exportação BibTeX, EndNote, RIS (RefMan) e RefWorks.
- Obs.: APA para legislação é aproximado; o APA não fixa formato para leis.

## Referências de fontes ainda não catalogadas
- O campo "Fontes e bibliografia" de cada post ainda é texto livre.
- Próximo passo: ferramenta que lista as linhas desse campo e sugere cadastrar cada obra,
  depois troca a menção no texto pelo shortcode [hbv_obra].

## Conferências pendentes
- Formato ABNT de legislação municipal (BOA VIAGEM (CE)) e entidade autora do site.
- Página e intervalo de páginas nas citações: sigue NBR 10520 ((SOBRENOME, ano, p. X)).

## Referência externa
- MORE (UFSC): gera apenas ABNT NBR 6023 para livros, artigos e legislação; sem APA e sem exportação.

## Ajuste de formato por tipo de referência (versão futura)
- Tela administrativa com um modelo ABNT e um APA para cada tipo de referência.
- Marcadores: {autor}, {titulo}, {editora}, {ano}, {periodico}, {volume}, {paginas}, {instituicao}, {local}, {link}, {acesso}.
- Cada trecho do modelo some quando todos os seus marcadores estiverem vazios, para não sobrar pontuação.
- Limitação: casos fora do padrão do tipo (ex.: reportagem sem jornal, livro com dois autores) não ficam perfeitos pelo modelo. Decidir depois: texto incompleto sinalizado para revisão ou regra específica por tipo.
- Decisão do usuário: fica para versão futura; os campos de ajuste manual por obra foram removidos (commit 6a2107d).

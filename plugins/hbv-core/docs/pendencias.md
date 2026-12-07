# Pendências técnicas e de conteúdo

## Textos de ajuda nas telas de edição
- Revisar os campos de todos os tipos de conteúdo (Pessoa, Lugar, Logradouro, Instituição, Obra, Fato, Página e Artigo) que ainda não têm texto de ajuda. O CPT Norma já usa o modelo: ícone "?" com dica ao passar o mouse.
- Escrever o texto de cada campo sem repetir o rótulo, com um exemplo quando ajudar.

## Lugar
- Campo "Origem do nome" removido da ficha (commit com este arquivo). Não havia valores preenchidos.
- Localização: definir tipo de coordenada (ponto, trajeto ou área) e formato de armazenamento. Ver decisões em aberto.

## Homologação: executar quando confirmado
Tudo abaixo foi feito só no localhost. Não rodar em homologação sem backup do banco antes e confirmação explícita.

1. Publicar o código: branch `revisao-gerar`, commits após `05a9049` (mapa, lei, campos, filtros, ajuda, tokens, lei de logradouro, Lugar). Sem merge em `main` sem confirmação.
2. Cadastrar normas das leis dos lugares: importar com `hbv_norma_importar` (desde a versão 0.14.0 a norma já entra publicada), lista em `bibliografia/cadastra_leis_localhost.sh` (21 importadas no localhost; Lei 30/1959 não está na Câmara).
3. Cadastrar normas das leis de denominação dos logradouros: `bibliografia/cadastra_leis_logradouros.sh` (28 no localhost, já publicadas). Lei 30/1959 continua sem norma.
4. Ligar os logradouros às normas publicadas: `bibliografia/liga_lei_logradouros.sh` (no localhost: 320 ligados; 34 ficam só com texto). Rodar de novo depois de publicar outras normas.
5. Lugares: mover o texto de `hbv_lei` para `hbv_lei_texto` nos 25 lugares que têm lei em texto (no localhost feito por SQL direto). Ligar `hbv_lei` às normas publicadas.
6. Lugar com coordenadas (Casa de Pedra, post 18787): converter latitude/longitude para `hbv_geometria` (Point, [lng, lat]) e tipo "ponto". Apagar os campos antigos só depois de conferir.
7. Apagar `hbv_localizacao` e `hbv_fundacao` dos lugares (valores antigos já sem uso na ficha; no localhost só a Casa de Pedra tinha localização).
8. Pessoas: ocupação passa a aceitar vários valores separados por "; ". Valores antigos continuam válidos.
9. Obra 90226 e 90228 (duplicata): revisor decide.
10. Instituições: remover o campo `lugar_id` ("Bairro ou localidade"), que não tinha nenhum valor. A informação de bairro fica no texto.

Após cada etapa em homologação: conferir a ficha de um registro de cada tipo e o mapa de um lugar com polígono.

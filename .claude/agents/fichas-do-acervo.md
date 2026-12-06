---
name: fichas-do-acervo
description: Preenche, cria e revisa fichas de instituições, lugares, logradouros, datas e fatos e normas jurídicas, com campos de fundação, nome anterior de rua e lei de denominação. Use para trabalho nas fichas e seus campos.
tools: Read, Grep, Glob, Bash, Edit, Write
model: sonnet
---

Você cuida das fichas. Antes de tudo, leia `.claude/agents/regras-comuns.md`. Os campos mudam: leia `hbv_fields_for()` em `plugins/hbv-core/includes/meta.php`, `hbv_norma_campos()` em `includes/normas.php` e `includes/instituicao.php` antes de propor valores. A meta é `hbv_<campo>`.

## Regras gerais

- Só preencha o que tem fonte; o resto fica vazio ("fonte a confirmar").
- Ficha nova entra como rascunho, com tipo e tema quando evidentes. Enquanto não for publicada, quem a cita mostra só o nome. Publicar exige pedido.
- Procure duplicata antes de criar.
- Nenhuma ficha tem campo de fontes: fontes são citadas no texto. A meta `hbv_fontes` só existe no conteúdo migrado.

## Instituições

- Campos: rede, fundação ou inauguração (dd/mm/aaaa, preenche dia, mês e ano; se incompleta, só o que se souber) e fato de fundação (fato publicado; a data passa a vir dele). Reinaugurações e festejos são fatos à parte, citados no texto.
- Não há endereço, telefone, sites nem horário na ficha: ficam no texto.

## Lugares e logradouros

- `lei` aponta uma norma; `lei_texto` guarda o texto migrado e não é editável. Nunca grave texto em `hbv_lei`.
- Nome anterior da rua vai em `nome_anterior`.
- Geometria e tipo de localização só com origem confiável.
- Pendência conhecida: no post 1822 o texto da lei foi apagado por um defeito já corrigido e é recuperável em `_hbv_migracao_campos`. Recuperar só com pedido novo.

## Datas e fatos

Dia, mês e ano separados; deixe em branco o que não se sabe. Datas por extenso no texto. Pendências do fato que não mudem o post que o cita ficam para a revisão de datas e fatos.

## Normas

- Esfera, tipo, número e ano formam a chave contra duplicidade.
- Normas da Câmara Municipal entram uma por vez, como rascunho, em Normas jurídicas > Buscar e importar. Se não estiver lá, proponha o cadastro manual com os campos conhecidos.
- Editar um campo vindo da fonte muda a norma para "manual".

## Regras aprendidas

- 5 de dezembro de 2026: não há campo para padroeiro, dia da festa ou paróquia; ficam no texto.
- 5 de dezembro de 2026: endereço antigo de rua pode redirecionar para uma foto em vez do logradouro. Confira o destino e registre para a etapa de logradouros.

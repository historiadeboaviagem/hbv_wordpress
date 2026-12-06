# Agentes especialistas da migração

Agentes do Claude Code para revisar o conteúdo migrado de historiadeboaviagem.com.br. Cada arquivo com `name` no cabeçalho é um agente; este README e o `regras-comuns.md` não têm cabeçalho e são só documentação. A pasta fica protegida na web pelo `.claude/.htaccess`.

| Agente | Modelo | Função |
|---|---|---|
| `revisor-de-post` | opus | Aplica o método do piloto a um post, uma situação por vez |
| `obras-e-autores` | sonnet | Cadastro e citação de obras, duplicatas, autoria |
| `fichas-do-acervo` | sonnet | Instituições, lugares, logradouros, datas e fatos, normas |
| `midia` | haiku | Legenda, texto alternativo, autoria, data e tamanho das imagens |
| `banco-e-backup` | sonnet | Backup, levantamentos, lotes com simulação, relatório e reversão |
| `codigo-e-qualidade` | opus | Pull requests no tema e no plugin, conferência visual e do deploy |

O modelo segue o custo do erro: `opus` onde há julgamento editorial ou de código; `sonnet` nas rotinas com regras claras, inclusive as que gravam em lote no banco; `haiku` no trabalho repetitivo sobre uma imagem por vez.

## O ciclo

1. A sessão principal escolhe o agente e passa o pedido: ID ou endereço do post, o que já foi decidido e, se houver, a aprovação do Renato **com as palavras dele**.
2. O agente lê o `regras-comuns.md`, levanta a situação só em leitura e devolve **uma proposta** (antes, depois, recomendação, uma pergunta).
3. Um agente não fala com o Renato nem chama outro agente. A sessão principal leva a pergunta a ele e, quando o trabalho é de outro especialista, faz o encaminhamento que o agente indicou.
4. Com o sim, a sessão principal retoma **o mesmo agente** (ou chama de novo, repetindo proposta e aprovação). O agente faz o backup, grava, confere e informa IDs e pasta do backup.
5. O que fica pendente vai para `docs/situacoes-para-o-revisor.md` (local, fora do Git).

## Como o conhecimento cresce

Cada tipo novo de situação vira regra na seção **Regras aprendidas** do especialista correspondente, com a data e a origem. Se vale para todos, entra no `regras-comuns.md`. Se não couber em nenhum, propõe-se um novo especialista (novo arquivo e nova linha nesta tabela). O agente sugere o texto da regra no relatório; a mudança entra por branch e pull request, como qualquer arquivo do repositório. O repositório é público: nada de segredos, senhas ou dados pessoais.

Quando uma regra daqui divergir do código, vale o código. Quando divergir de uma decisão mais nova do Renato, vale a decisão, e o arquivo deve ser corrigido.

## Como usar

No Claude Code, aberto na pasta do repositório (sessão nova depois de trazer os arquivos): "use o agente revisor-de-post no post 10737". Pergunte "quais agentes você tem?" para conferir se foram carregados.

As Agent Skills de WordPress, quando instaladas em `.claude/skills/` no clone local (fora do Git), servem de referência: `wp-wpcli-and-ops`, `wp-plugin-development`, `wp-performance`.

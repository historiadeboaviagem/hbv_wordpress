# Hospedagem: consulta rápida

Procedimentos do site historiadeboaviagem.com.br que podem ser públicos. **Este repositório é público.** Caminhos no servidor, acessos, endereços IP, contas, datas de vencimento e pendências de segurança ficam no repositório privado de operação (ver "Perfis"), nunca aqui.

Regra de consulta e gravação: [`.claude/CLAUDE.md`](../../.claude/CLAUDE.md), seção "Hospedagem".

Situação registrada em 7 de dezembro de 2026. Confira antes de confiar: o painel e o servidor mudam sem passar por este arquivo.

## Perfis

| Perfil | Para quem | Arquivo no repositório privado `hbv-operacao` |
|---|---|---|
| `admin-tecnico` | quem cuida de código, servidor, deploy e banco | `perfis/admin-tecnico.md` |
| `editor-chefe` | quem cuida do conteúdo e do painel do WordPress | `perfis/editor-chefe.md` |

Clone `historiadeboaviagem/hbv-operacao` ao lado deste repositório. O arquivo `perfil-ativo`, na raiz do clone e não versionado, contém só o nome do perfil daquela máquina. O acesso é por convite da conta dona. Perfil novo parte de [`modelo-perfil.md`](modelo-perfil.md).

Os dois perfis têm os mesmos poderes: o conteúdo é decidido pelo `editor-chefe` e a parte técnica pelo `admin-tecnico`.

## Ambiente de produção

- Hospedagem compartilhada na Hostinger, administrada pelo hPanel.
- Endereço principal **sem `www`**; o `www` e o `http` redirecionam para ele.
- HTTPS com certificado Let's Encrypt emitido pela hospedagem.
- Plugins do acervo: `hbv-core`; tema: `hbv-memoria`.
- Não há ambiente de homologação ativo: o endereço temporário anterior ao domínio não abre mais as páginas.

## Deploy

O que entra na `main` é implantado automaticamente em `wp-content/`. **Todo merge é publicação.** O deploy leva só o código; conteúdo e ajustes do painel ficam no banco. Detalhes e armadilhas: [`.claude/CLAUDE.md`](../../.claude/CLAUDE.md).

## Servidor e WP-CLI

- Acesso por SSH, com chave. O atalho e a pasta do WordPress estão no perfil `admin-tecnico`.
- `wp db query` e `wp db export` não funcionam (`proc_open` desativado). Consulte com script PHP (`wp eval-file -`) e faça dump com `mysqldump`.

## `.htaccess` da raiz do site

Não é versionado. Além do bloco do WordPress, tem, **antes** de `# BEGIN WordPress`:

```apache
# HBV: o log de erros do PHP nao pode ser lido pelo navegador
<Files "error_log">
Require all denied
</Files>
```

Depois de migração ou restauração, confira que `/error_log` responde 403. Antes de editar o arquivo, copie-o para fora da pasta pública.

## Links permanentes

Estrutura `/%postname%/`. **Sintoma:** páginas do acervo (instituições, obras, lugares, biografias) dão 404 e a página inicial abre. **Causa provável:** regras gravadas sem os tipos do acervo. **Solução** (aconteceu na troca do domínio): no painel, *Configurações → Links permanentes → Salvar alterações*, sem mudar nada.

## Buscadores

- *Configurações → Leitura*: a opção que pede aos buscadores para não indexar fica **desmarcada**.
- Mapa do site: `/wp-sitemap.xml` (o `/sitemap.xml` redireciona). Com a indexação bloqueada, o mapa responde 404.
- Search Console: o mapa foi enviado em 7 de dezembro de 2026; acompanhar erros 404 nas primeiras semanas.

## Domínio e DNS

- DNS apontado para a hospedagem em 7 de dezembro de 2026.
- O domínio não é usado para e-mail.
- Antes de alterar registros, anote os valores atuais no perfil `admin-tecnico`.

## Backup e restauração

- Plano atual com backup automático **semanal** da hospedagem; cada ponto tem arquivos e banco.
- Onde: hPanel → o site → **Arquivos → Backups**.
- Baixar arquivos (`.tar.gz`): **Restore and download** → **Files backups** → data → **Download files**.
- Baixar banco (`.sql.gz`): **Database backups** → data e banco → **Download database**.
- Há também o download completo, com link enviado ao e-mail principal da conta.
- Não há envio direto ao Google Drive: baixe e suba os arquivos, em pasta privada (o banco tem dados de usuários).
- **Antes de gravar no site**, faça a cópia descrita em [`.claude/agents/regras-comuns.md`](../../.claude/agents/regras-comuns.md). Ela fica no mesmo servidor e não substitui cópia externa.

Opções não contratadas nem agendadas:

- Backup diário pago ([como ativar](https://www.hostinger.com/support/1665153-how-to-activate-daily-backups-in-hostinger/)).
- Cópia semanal do banco e dos `uploads` para um computador, por SSH. Depende de o computador estar ligado, de espaço em disco e do acesso funcionando.

## Se o site cair

| Sintoma | O que conferir |
|---|---|
| Erro 500 ou "Error establishing a database connection" | Em 7 de dezembro de 2026 o banco recusou conexões por alguns minutos e voltou sozinho (causa desconhecida). Espere alguns minutos; se persistir ou repetir, abra chamado na hospedagem. |
| 404 nas páginas do acervo | "Links permanentes", acima. |
| Estilo antigo depois do deploy | A versão dos arquivos usa `hbv_asset_version()`; confira se o deploy terminou. |

## Depois de trocar domínio, pasta ou hospedagem

1. Conferir DNS e certificado.
2. `wp search-replace --dry-run` do endereço antigo; trocar só depois de ver a simulação.
3. Salvar os links permanentes.
4. Conferir o bloqueio do `/error_log` e o destino do deploy.
5. Liberar a indexação e conferir o mapa do site.
6. Testar página inicial, índices, uma ficha de cada tipo, busca, imagens, contato e login.
7. Atualizar os perfis no `hbv-operacao` (as pastas do servidor podem mudar).

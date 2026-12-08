# Preparar um computador com Windows para o código

Vale para cada computador novo e cada clone novo deste repositório. O `hbv-operacao` tem a própria preparação, diferente desta (ver o `README.md` dele).

1. Clonar: `git clone https://github.com/historiadeboaviagem/hbv_wordpress.git`
2. Na raiz do clone: `powershell -ExecutionPolicy Bypass -File tools\preparar-ambiente.ps1`
3. Se o script apontar algo em falta, instalar com o comando mostrado, abrir um terminal novo e rodar de novo.
4. Autenticar no GitHub, se preciso: `gh auth login`.
5. Conferir: `pre-commit run --all-files`.

O script confere Git, GitHub CLI, PHP, Node e uv; instala o `pre-commit` com o uv quando ele falta ou não funciona; instala os hooks do repositório.

Para subir o WordPress local (WSL e Docker): [`../ambiente-local/INSTALACAO.md`](../ambiente-local/INSTALACAO.md).

## Branches depois do merge

- No GitHub: a opção "Automatically delete head branches" do repositório (só o dono da conta altera). Sem ela, faça o merge com `gh pr merge NUMERO --merge --delete-branch`.
- No computador: depois do merge, `git switch main` e `git pull`. O hook `post-merge` apaga as branches já incorporadas e excluídas no remoto.

---
trigger: always_on
---

# Regras de Fluxo Git do Projeto

Siga obrigatoriamente estas regras em qualquer tarefa de código ou documentação neste repositório:

1. **Nenhum commit direto na `main`:** Código e documentação só entram na `main` por meio de Pull Request no repositório remoto (`origin`). Sempre crie uma branch curta a partir da `main` atualizada antes de commitar.
2. **Sincronizar local e remoto antes de qualquer commit:** Antes de executar `git commit`, rode `git fetch origin --prune` e garanta que a branch atual contém os commits mais recentes de `origin/main` (atualizando com rebase ou merge se estiver atrás).
3. **Remover branches já mergeadas:** Toda branch cujo PR for mergeado com sucesso na `main` deve ser removida do repositório remoto (quando não removida automaticamente pelo GitHub) e do repositório local (`git checkout main && git pull --ff-only origin main && git branch -d <branch>`).

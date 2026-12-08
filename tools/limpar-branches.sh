#!/usr/bin/env bash
# Apaga as branches locais já incorporadas à main e excluídas no remoto.
# Só apaga quando as duas condições valem; a branch atual nunca é apagada.
git fetch --prune --quiet origin || exit 0
atual=$(git symbolic-ref --quiet --short HEAD || true)
git for-each-ref --format='%(refname:short) %(upstream:track)' refs/heads |
while read -r branch estado; do
  [ "$branch" = "main" ] && continue
  [ "$branch" = "$atual" ] && continue
  [ "$estado" = "[gone]" ] || continue
  git merge-base --is-ancestor "$branch" origin/main || continue
  git branch -D "$branch"
done
exit 0

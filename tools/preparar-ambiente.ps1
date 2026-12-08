# Prepara um computador com Windows para este repositório. Pode ser rodado de novo sem problema.
# Rode na raiz do clone:  powershell -ExecutionPolicy Bypass -File tools\preparar-ambiente.ps1
$ErrorActionPreference = 'Stop'
Set-Location (git rev-parse --show-toplevel)
$faltam = @()

function Test-Ferramenta($comando, $pacote) {
    if (Get-Command $comando -ErrorAction SilentlyContinue) { Write-Host "ok     $comando" }
    else { Write-Host "FALTA  $comando  ->  $pacote"; $script:faltam += $comando }
}

Test-Ferramenta git  'winget install --id Git.Git -e'
Test-Ferramenta gh   'winget install --id GitHub.cli -e'
Test-Ferramenta php  'winget install --id PHP.PHP.8.3 -e'
Test-Ferramenta node 'winget install --id OpenJS.NodeJS.LTS -e'
Test-Ferramenta uv   'winget install --id astral-sh.uv -e'

if ($faltam.Count) {
    Write-Host "`nInstale o que falta, abra um terminal novo e rode este script outra vez."
    exit 1
}

# Um pre-commit apontando para um Python removido sai com erro e sem mensagem.
$funciona = $false
if (Get-Command pre-commit -ErrorAction SilentlyContinue) {
    $ErrorActionPreference = 'Continue'
    pre-commit --version *> $null; $funciona = ($LASTEXITCODE -eq 0)
    $ErrorActionPreference = 'Stop'
}
if (-not $funciona) {
    uv tool install --force pre-commit
    if ($LASTEXITCODE) { throw 'Falhou a instalação do pre-commit.' }
    uv tool update-shell
    $env:PATH = "$HOME\.local\bin;$env:PATH"
}
pre-commit --version

if (git config --get core.hooksPath) {
    # Máquina com despachante de hooks próprio: não instalar por cima.
    git config regras.preCommit true
    Write-Host 'core.hooksPath definido: marquei regras.preCommit. A limpeza automática de branches depende do seu despachante.'
} else {
    pre-commit install
    if ($LASTEXITCODE) { throw 'Falhou pre-commit install.' }
}
git config fetch.prune true
gh auth status
Write-Host "`nPronto. Confira com: pre-commit run --all-files"

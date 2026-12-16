param([Parameter(Mandatory=$true)][string]$OutputDirectory)
$ErrorActionPreference='Stop'
$projectRoot=Split-Path -Parent $PSScriptRoot
Push-Location $projectRoot
try {
    if (git status --porcelain) { throw 'Create/review a scoped clean candidate checkpoint before packaging. No worktree files will be staged automatically.' }
    if (-not (Test-Path -LiteralPath 'public\build\manifest.json')) { throw 'Run npm ci and npm run build on this exact candidate first.' }
    $releaseCommit=(git rev-parse HEAD).Trim()
    $outRoot=[IO.Path]::GetFullPath($OutputDirectory)
    if ($outRoot.StartsWith($projectRoot+[IO.Path]::DirectorySeparatorChar,[StringComparison]::OrdinalIgnoreCase)) { throw 'Write artifacts outside the source worktree.' }
    New-Item -ItemType Directory -Path $outRoot -Force | Out-Null
    $archive=Join-Path $outRoot ('keystone-release00-'+$releaseCommit.Substring(0,12)+'.tar')
    if (Test-Path -LiteralPath $archive) { throw 'Artifact already exists; no overwrite performed.' }
    git archive --format=tar --output=$archive HEAD app bootstrap config database/migrations public resources routes storage artisan composer.json composer.lock package.json package-lock.json vite.config.ts tsconfig.json deployment
    if ($LASTEXITCODE -ne 0) { throw 'Git source archive failed.' }
    tar.exe -rf $archive public/build
    if ($LASTEXITCODE -ne 0) { throw 'Compiled asset append failed.' }
    $hash=(Get-FileHash -LiteralPath $archive -Algorithm SHA256).Hash.ToLowerInvariant()
    [ordered]@{commit=$releaseCommit;artifact=[IO.Path]::GetFileName($archive);sha256=$hash;bytes=(Get-Item -LiteralPath $archive).Length;source='approved 5fd27f3 baseline plus reviewed Release 0 boundary';database='none';vendor='not bundled; composer install --no-dev --prefer-dist --optimize-autoloader from unchanged lock on target';node_modules='excluded';sprint01='excluded';theory_selection='excluded'} | ConvertTo-Json | Set-Content -LiteralPath ($archive+'.json')
    Write-Output $archive
    Write-Output ('SHA256 '+$hash)
} finally { Pop-Location }

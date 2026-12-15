# Gera o pacote de instalação Hostinger (Laravel): pasta + ZIP
# Uso: .\scripts\pack-hostinger.ps1
$ErrorActionPreference = "Stop"

$Root = Split-Path -Parent $PSScriptRoot
$Out = Join-Path $Root "dist\hostinger"
$Zip = Join-Path $Root "dist\lemos-dev-studio-hostinger.zip"
$Stamp = Get-Date -Format "yyyyMMdd-HHmmss"

Set-Location $Root
$env:Path = "$env:USERPROFILE\.config\herd-lite\bin;$env:Path"

function Require-Cmd([string]$Name) {
    if (-not (Get-Command $Name -ErrorAction SilentlyContinue)) {
        throw "Comando '$Name' nao encontrado. Instale e reabra o terminal."
    }
}

Write-Host "============================================" -ForegroundColor Cyan
Write-Host " Lemos Dev Studio — pacote Hostinger" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

Require-Cmd "php"
Require-Cmd "composer"
Require-Cmd "npm"

Write-Host "[1/8] Composer (producao, sem --dev)..." -ForegroundColor Yellow
composer install --no-dev --optimize-autoloader --no-interaction
if ($LASTEXITCODE -ne 0) { throw "Falha no composer install --no-dev" }

Write-Host "[2/8] NPM install..." -ForegroundColor Yellow
npm install --ignore-scripts
if ($LASTEXITCODE -ne 0) { throw "Falha no npm install" }

Write-Host "[3/8] Build dos assets (Vite)..." -ForegroundColor Yellow
npm run build
if ($LASTEXITCODE -ne 0) { throw "Falha no npm run build" }

Write-Host "[4/8] Limpando caches locais..." -ForegroundColor Yellow
php artisan config:clear --ansi | Out-Null
php artisan route:clear --ansi | Out-Null
php artisan view:clear --ansi | Out-Null
Remove-Item -Path "bootstrap\cache\*.php" -Force -ErrorAction SilentlyContinue
Get-ChildItem "bootstrap\cache" -Force -ErrorAction SilentlyContinue |
    Where-Object { $_.Name -ne ".gitignore" } |
    Remove-Item -Recurse -Force -ErrorAction SilentlyContinue
Remove-Item -Path "storage\framework\cache\data\*" -Recurse -Force -ErrorAction SilentlyContinue
Remove-Item -Path "storage\framework\views\*" -Force -ErrorAction SilentlyContinue
Remove-Item -Path "storage\framework\sessions\*" -Force -ErrorAction SilentlyContinue
Remove-Item -Path "storage\logs\*.log" -Force -ErrorAction SilentlyContinue

Write-Host "[5/8] Montando pasta dist\hostinger..." -ForegroundColor Yellow
if (Test-Path $Out) { Remove-Item $Out -Recurse -Force }
New-Item -ItemType Directory -Path $Out -Force | Out-Null

$itemsToCopy = @(
    "app",
    "bootstrap",
    "config",
    "database",
    "public",
    "resources",
    "routes",
    "vendor",
    "artisan",
    "composer.json",
    "composer.lock"
)

foreach ($item in $itemsToCopy) {
    $src = Join-Path $Root $item
    $dst = Join-Path $Out $item
    if (-not (Test-Path $src)) {
        Write-Host "  [AVISO] Nao encontrado: $item" -ForegroundColor DarkYellow
        continue
    }
    Write-Host "  Copiando: $item" -ForegroundColor Gray
    if ((Get-Item $src).PSIsContainer) {
        New-Item -ItemType Directory -Path $dst -Force | Out-Null
        # Copia item a item para evitar junction public\storage
        Get-ChildItem -Force -Path $src | ForEach-Object {
            if ($item -eq "public" -and $_.Name -eq "storage") { return }
            if ($item -eq "database" -and $_.Name -eq "database.sqlite") { return }
            Copy-Item -Force -Recurse $_.FullName (Join-Path $dst $_.Name)
        }
    } else {
        Copy-Item -Force $src $dst
    }
}

$storageDirs = @(
    "storage\app\public",
    "storage\app\private",
    "storage\framework\cache\data",
    "storage\framework\sessions",
    "storage\framework\views",
    "storage\logs"
)
foreach ($dir in $storageDirs) {
    $path = Join-Path $Out $dir
    New-Item -ItemType Directory -Path $path -Force | Out-Null
    New-Item -ItemType File -Path (Join-Path $path ".gitkeep") -Force | Out-Null
}

# Remover caches / lixo que possam ter vindo na copia
@(
    "storage\framework\views\*.php",
    "storage\logs\*.log",
    "bootstrap\cache\packages.php",
    "bootstrap\cache\services.php",
    "bootstrap\cache\config.php",
    "bootstrap\cache\routes-v7.php",
    "bootstrap\cache\events.php"
) | ForEach-Object {
    Remove-Item -Path (Join-Path $Out $_) -Force -ErrorAction SilentlyContinue
}

Write-Host "[6/8] Arquivos de configuracao Hostinger..." -ForegroundColor Yellow

$htaccessRoot = @"
DirectoryIndex index.php default.php

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Se o arquivo/pasta ja existe na raiz, serve direto
    RewriteCond %{REQUEST_FILENAME} -f [OR]
    RewriteCond %{REQUEST_FILENAME} -d
    RewriteRule ^ - [L]

    # Demais requests vao para public/ (assets + front controller)
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ public/`$1 [L]
</IfModule>
"@
Set-Content -Path (Join-Path $Out ".htaccess") -Value $htaccessRoot -Encoding UTF8

Copy-Item (Join-Path $Root "deploy\hostinger\index.php") (Join-Path $Out "index.php") -Force
Copy-Item (Join-Path $Root "deploy\hostinger\default.php") (Join-Path $Out "default.php") -Force

$envExample = @"
APP_NAME="Lemos Dev Studio"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://jlemos.digital

ALLOW_REGISTRATION=false

OPEN_METEO_API_KEY=

APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=pt_BR

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
# No site Hostinger use localhost. srvXXXX.hstgr.io e para acesso externo.
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=uXXXXXX_lemos
DB_USERNAME=uXXXXXX_lemos
DB_PASSWORD=sua-senha-mysql

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USERNAME=contato@seudominio.com.br
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="contato@seudominio.com.br"
MAIL_FROM_NAME="`${APP_NAME}"

VITE_APP_NAME="`${APP_NAME}"
"@
Set-Content -Path (Join-Path $Out ".env.example") -Value $envExample -Encoding UTF8

Copy-Item (Join-Path $Root "deploy\hostinger\INSTALL.md") (Join-Path $Out "INSTALL.md") -Force

$readmeDeploy = @"
Lemos Dev Studio — pacote Hostinger
Gerado em: $Stamp

1. Envie TODO o conteudo desta pasta para public_html
2. Copie .env.example para .env e preencha APP_URL + DB_* + MAIL_*
3. No SSH:
   php artisan key:generate --force
   chmod -R 775 storage bootstrap/cache
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
4. Crie o admin em /register e use /dashboard

Detalhes: INSTALL.md
"@
Set-Content -Path (Join-Path $Out "LEIA-ME-DEPLOY.txt") -Value $readmeDeploy -Encoding UTF8

Write-Host "[7/8] Criando ZIP..." -ForegroundColor Yellow
if (Test-Path $Zip) { Remove-Item $Zip -Force }
Compress-Archive -Path (Join-Path $Out "*") -DestinationPath $Zip -Force

Write-Host "[8/8] Restaurando Composer local (--dev)..." -ForegroundColor Yellow
composer install --optimize-autoloader --no-interaction | Out-Null

Write-Host ""
Write-Host "Pacote pronto:" -ForegroundColor Green
Write-Host "  pasta: $Out"
Write-Host "  zip:   $Zip"
Write-Host ""
Write-Host "Envie o conteudo do ZIP para public_html na Hostinger." -ForegroundColor Cyan

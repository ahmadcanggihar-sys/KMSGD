[CmdletBinding()]
param(
    [switch]$Production,
    [switch]$SkipBuild,
    [string]$PhpPath = 'php',
    [string]$NodePath = 'node',
    [string]$GitPath = 'git'
)

$ErrorActionPreference = 'Stop'
$root = [System.IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
Set-Location -LiteralPath $root

function Assert-Condition([bool]$Condition, [string]$Message) {
    if (-not $Condition) { throw "Preflight failed: $Message" }
}

Assert-Condition (Test-Path -LiteralPath (Join-Path $root 'composer.lock')) 'composer.lock is missing.'
Assert-Condition (Test-Path -LiteralPath (Join-Path $root 'package-lock.json')) 'package-lock.json is missing.'
Assert-Condition (Test-Path -LiteralPath (Join-Path $root '.env.example')) '.env.example is missing.'

if (Test-Path '.env') {
    $git = Get-Command $GitPath -ErrorAction SilentlyContinue
    if ($null -eq $git -and $GitPath -eq 'git' -and (Test-Path 'C:\Program Files\Git\cmd\git.exe')) {
        $git = Get-Command 'C:\Program Files\Git\cmd\git.exe'
    }
    Assert-Condition ($null -ne $git) 'Git is required to verify that .env is not tracked.'
    $trackedEnv = & $git.Source ls-files -- .env
    Assert-Condition ([string]::IsNullOrWhiteSpace(($trackedEnv -join ''))) '.env is tracked by Git.'
}

$paymentMatches = Get-ChildItem app, database, routes, resources -Recurse -File | Select-String -Pattern 'midtrans|xendit|stripe|paypal|checkout|billing|subscription|payment_gateway|payment_intent' -CaseSensitive:$false
Assert-Condition (-not $paymentMatches) 'payment-related implementation was found.'

if ($Production) {
    Assert-Condition (Test-Path '.env') 'production preflight requires a configured .env outside version control.'
    $envText = Get-Content '.env' -Raw
    Assert-Condition ($envText -match '(?m)^APP_ENV=production\s*$') 'APP_ENV must be production.'
    Assert-Condition ($envText -match '(?m)^APP_DEBUG=false\s*$') 'APP_DEBUG must be false.'
    Assert-Condition ($envText -match '(?m)^APP_KEY=.+\s*$') 'APP_KEY must be configured.'
    Assert-Condition ($envText -notmatch '(?m)^APP_KEY=$') 'APP_KEY must not be empty.'
    Assert-Condition ($envText -match '(?m)^APP_URL=https://kmsgd\.online/?\s*$') 'APP_URL must be the canonical HTTPS domain.'
}

$php = Get-Command $PhpPath -ErrorAction SilentlyContinue
Assert-Condition ($null -ne $php) "PHP executable '$PhpPath' is not available."
$composer = Get-Command composer -ErrorAction SilentlyContinue
Assert-Condition (($null -ne $composer) -or (Test-Path '.tools/composer.phar')) 'Composer is not available.'
$node = Get-Command $NodePath -ErrorAction SilentlyContinue
Assert-Condition ($null -ne $node) "Node executable '$NodePath' is not available."

Write-Output 'Deployment preflight passed: lockfiles, secret boundary, payment scope and required runtimes are valid.'
if ($Production) { Write-Output 'Production invariants passed: APP_ENV, APP_DEBUG, APP_KEY and canonical APP_URL.' }
if (-not $SkipBuild) { Write-Output 'Run the documented backend tests and frontend build before release; this script does not mutate production.' }

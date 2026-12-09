[CmdletBinding()]
param()

$ErrorActionPreference = 'Stop'
$required = @('package.json', 'package-lock.json', 'index.html', 'vite.config.js', 'public/_redirects', 'sanity/package.json', 'sanity/sanity.config.ts')
foreach ($path in $required) { if (-not (Test-Path -LiteralPath $path)) { throw "Preflight failed: missing $path" } }

if (Test-Path '.env') { throw 'Preflight failed: .env must not be used in a release workspace.' }
$secretFiles = Get-ChildItem -Recurse -File -Force | Where-Object { $_.FullName -notmatch '\\(\.git|node_modules|sanity\\node_modules|dist|sanity\\dist)\\' -and $_.Name -match '\.(pem|key|p12|pfx)$' }
if ($secretFiles) { throw "Preflight failed: private key files found: $($secretFiles.FullName -join ', ')" }
$secretMatches = Get-ChildItem resources, sanity, scripts -Recurse -File | Select-String -Pattern '-----BEGIN (RSA|OPENSSH|EC|DSA) PRIVATE KEY-----|sk-[A-Za-z0-9]{20,}|Bearer [A-Za-z0-9._-]{20,}' -CaseSensitive:$false
if ($secretMatches) { throw 'Preflight failed: credential-like material found in source.' }
$paymentMatches = Get-ChildItem resources, sanity -Recurse -File | Select-String -Pattern 'midtrans|xendit|stripe|paypal|checkout|billing|subscription|payment_gateway|payment_intent' -CaseSensitive:$false
if ($paymentMatches) { throw 'Preflight failed: payment-related implementation found.' }
Write-Output 'Pages preflight passed: required files, secret boundary and payment exclusion are clean.'

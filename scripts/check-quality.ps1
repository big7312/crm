param(
    [switch] $IncludeDependencyAudit,
    [string] $Php = $(if ($env:CRM_PHP_BINARY) { $env:CRM_PHP_BINARY } else { 'php' }),
    [string] $Root = (Resolve-Path "$PSScriptRoot\..")
)

$ErrorActionPreference = 'Stop'

function Invoke-Step {
    param(
        [string] $Name,
        [scriptblock] $Command
    )

    Write-Output ""
    Write-Output "==> $Name"
    & $Command
}

Invoke-Step 'Documentation checks' {
    powershell -ExecutionPolicy Bypass -File (Join-Path $Root 'scripts/check-docs.ps1')
}

Invoke-Step 'Backend formatter check' {
    Push-Location (Join-Path $Root 'backend')
    try {
        & $Php vendor/bin/pint --test
    } finally {
        Pop-Location
    }
}

Invoke-Step 'Backend tests' {
    Push-Location (Join-Path $Root 'backend')
    try {
        & $Php artisan test
    } finally {
        Pop-Location
    }
}

Invoke-Step 'Frontend typecheck' {
    Push-Location (Join-Path $Root 'frontend')
    try {
        npm run typecheck
    } finally {
        Pop-Location
    }
}

Invoke-Step 'Frontend lint' {
    Push-Location (Join-Path $Root 'frontend')
    try {
        npm run lint
    } finally {
        Pop-Location
    }
}

Invoke-Step 'Frontend tests' {
    Push-Location (Join-Path $Root 'frontend')
    try {
        npm run test
    } finally {
        Pop-Location
    }
}

Invoke-Step 'Frontend build' {
    Push-Location (Join-Path $Root 'frontend')
    try {
        npm run build
    } finally {
        Pop-Location
    }
}

if ($IncludeDependencyAudit) {
    Invoke-Step 'Backend dependency audit' {
        Push-Location (Join-Path $Root 'backend')
        try {
            composer audit --locked
        } finally {
            Pop-Location
        }
    }

    Invoke-Step 'Frontend dependency audit' {
        Push-Location (Join-Path $Root 'frontend')
        try {
            npm audit --audit-level=high
        } finally {
            Pop-Location
        }
    }
}

Write-Output ""
Write-Output 'Quality checks passed.'

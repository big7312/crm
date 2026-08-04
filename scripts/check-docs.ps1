param(
    [string] $Root = (Resolve-Path "$PSScriptRoot\..")
)

$ErrorActionPreference = 'Stop'

$requiredPaths = @(
    'docs/README.md',
    'docs/documentation-policy.md',
    'docs/user-guide/README.md',
    'docs/user-guide/getting-started.md',
    'docs/user-guide/operator.md',
    'docs/user-guide/sales-agent.md',
    'docs/user-guide/sales-manager.md',
    'docs/user-guide/marketing.md',
    'docs/user-guide/backoffice.md',
    'docs/user-guide/administrator.md',
    'docs/product-guide/README.md',
    'docs/product-guide/product-overview.md',
    'docs/product-guide/business-process.md',
    'docs/product-guide/key-capabilities.md',
    'docs/product-guide/roles-and-workspaces.md',
    'docs/product-guide/analytics-and-kpi.md',
    'docs/images/README.md',
    'docs/images/user-guide/README.md',
    'docs/images/product-guide/README.md'
)

$failures = New-Object System.Collections.Generic.List[string]

foreach ($relativePath in $requiredPaths) {
    $path = Join-Path $Root $relativePath

    if (-not (Test-Path -LiteralPath $path)) {
        $failures.Add("Missing required documentation path: $relativePath")
    }
}

$markdownFiles = Get-ChildItem -LiteralPath (Join-Path $Root 'docs') -Recurse -File -Filter '*.md'

foreach ($file in $markdownFiles) {
    $relativeFile = Resolve-Path -LiteralPath $file.FullName -Relative
    $content = Get-Content -LiteralPath $file.FullName -Raw

    if ([string]::IsNullOrWhiteSpace($content)) {
        $failures.Add("Empty documentation file: $relativeFile")
    }

    $imageMatches = [regex]::Matches($content, '!\[[^\]]*\]\(([^)]+)\)')

    foreach ($match in $imageMatches) {
        $target = $match.Groups[1].Value.Trim()

        if ($target.StartsWith('http://') -or $target.StartsWith('https://')) {
            $failures.Add("Remote image reference is not allowed in ${relativeFile}: $target")
            continue
        }

        if (-not ($target.StartsWith('../images/') -or $target.StartsWith('images/'))) {
            $failures.Add("Image reference must point to docs/images in ${relativeFile}: $target")
            continue
        }

        $baseDir = Split-Path -Parent $file.FullName
        $resolvedTarget = Join-Path $baseDir $target

        if (-not (Test-Path -LiteralPath $resolvedTarget)) {
            $failures.Add("Missing referenced image in ${relativeFile}: $target")
        }
    }
}

$imageRoot = Join-Path $Root 'docs/images'
$imageFiles = Get-ChildItem -LiteralPath $imageRoot -Recurse -File |
    Where-Object { $_.Name -notin @('.gitkeep', 'README.md') }

foreach ($image in $imageFiles) {
    $relativeImage = Resolve-Path -LiteralPath $image.FullName -Relative

    if ($image.Extension.ToLowerInvariant() -notin @('.png', '.jpg', '.jpeg', '.webp', '.svg')) {
        $failures.Add("Unsupported documentation image type: $relativeImage")
    }

    if ($image.BaseName -match '(fake|mockup|invented|placeholder)') {
        $failures.Add("Documentation image name suggests non-real product imagery: $relativeImage")
    }
}

if ($failures.Count -gt 0) {
    foreach ($failure in $failures) {
        Write-Error $failure
    }

    exit 1
}

Write-Output 'Documentation checks passed.'

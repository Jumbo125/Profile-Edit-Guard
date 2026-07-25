[CmdletBinding()]
param()

$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$manifestPath = Join-Path $projectRoot 'profileeditguard.xml'
$distDirectory = Join-Path $projectRoot 'dist'

if (-not (Test-Path -LiteralPath $manifestPath -PathType Leaf)) {
    throw "Manifest nicht gefunden: $manifestPath"
}

do {
    $version = (Read-Host 'Release-Version (z. B. 1.0.2)').Trim()

    if ($version -notmatch '^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.-]+)?$') {
        Write-Warning 'Bitte eine semantische Version eingeben, z. B. 1.0.2 oder 1.1.0-beta.1.'
    }
} while ($version -notmatch '^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.-]+)?$')

[xml]$manifest = Get-Content -LiteralPath $manifestPath -Raw
$manifest.extension.version = $version
$settings = [System.Xml.XmlWriterSettings]::new()
$settings.Indent = $true
$settings.Encoding = [System.Text.UTF8Encoding]::new($false)
$writer = [System.Xml.XmlWriter]::Create($manifestPath, $settings)
try {
    $manifest.Save($writer)
} finally {
    $writer.Dispose()
}

New-Item -ItemType Directory -Force -Path $distDirectory | Out-Null
$packagePath = Join-Path $distDirectory "plg_system_profileeditguard_v$version.zip"
if (Test-Path -LiteralPath $packagePath) {
    Remove-Item -LiteralPath $packagePath -Force
}

$releaseFiles = @(
    'profileeditguard.xml',
    'services',
    'src',
    'language',
    'LICENSE'
)

Compress-Archive -LiteralPath ($releaseFiles | ForEach-Object { Join-Path $projectRoot $_ }) -DestinationPath $packagePath -CompressionLevel Optimal

Write-Host "Release erstellt: $packagePath"
Write-Host "Manifest-Version: $version"

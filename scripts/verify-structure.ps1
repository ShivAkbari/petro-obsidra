$ErrorActionPreference = "Stop"

$root = Split-Path -Parent $PSScriptRoot
$requiredPaths = @(
    "LICENSE.md",
    "composer.json",
    "config/petro_obsidra.php",
    "routes/api-integration.php",
    "modules/PetroObsidraServiceProvider.php",
    "modules/Authentication/Services/ObsidraOidcService.php",
    "modules/Authentication/Services/IdentityMappingService.php",
    "modules/Infrastructure/Services/NodeSyncService.php",
    "modules/GameHosting/Services/PterodactylWingsEngine.php",
    "modules/Api/Controllers/IntegrationApiController.php",
    "integrations/ObsidraCore/ObsidraCoreClient.php",
    "integrations/Razorpay/RazorpayWebhookVerifier.php",
    "documentation/ARCHITECTURE.md",
    "documentation/DATABASE.md",
    "documentation/AUTHENTICATION.md",
    "documentation/API.md",
    "documentation/INTEGRATIONS.md",
    "documentation/MIGRATION.md",
    "documentation/DEPLOYMENT.md",
    "documentation/DEVELOPMENT.md"
)

$missing = @()
foreach ($rel in $requiredPaths) {
    $full = Join-Path $root $rel
    if (-not (Test-Path $full)) {
        $missing += $rel
    }
}

if ($missing.Count -gt 0) {
    Write-Error "Missing required Petro-OBSIDRA files: $($missing -join ', ')"
    exit 1
}

Write-Host "Petro-OBSIDRA structure check passed ($($requiredPaths.Count) files verified)." -ForegroundColor Green

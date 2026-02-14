$ErrorActionPreference = "Stop"

$files = @(
  "public/index.php",
  "Core/functions.php",
  "Http/controllers/posts/index.php",
  "Http/controllers/posts/show.php",
  "Http/controllers/posts/store.php",
  "Http/controllers/posts/update.php",
  "Http/controllers/posts/destroy.php",
  "Http/controllers/session/store.php",
  "Http/controllers/registration/store.php"
)

foreach ($file in $files) {
  if (-not (Test-Path $file)) {
    Write-Error "Missing file: $file"
    exit 1
  }

  php -l $file | Out-Host
  if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
  }
}

Write-Host "Smoke lint passed."

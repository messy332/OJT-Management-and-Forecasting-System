param(
  [Parameter(Mandatory=$true)]
  [ValidateSet('mysql','supabase')]
  [string]$Target
)

$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$src = switch ($Target) {
  'mysql' { Join-Path $root '.env.mysql' }
  'supabase' { Join-Path $root '.env.nextgen' }
}
$dst = Join-Path $root '.env'

if (!(Test-Path $src)) {
  Write-Error "Missing source env file: $src"
  exit 1
}

Copy-Item $src $dst -Force
Write-Host "Switched .env to $Target ($src)"

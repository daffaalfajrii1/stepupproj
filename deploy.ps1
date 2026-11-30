& "C:\Program Files\Git\bin\bash.exe" (Join-Path $PSScriptRoot "deploy.sh")
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

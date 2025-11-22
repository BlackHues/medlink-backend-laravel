# PowerShell script to set git remote origin URL
# Run this script from the doctor_backend directory

$remoteUrl = "https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git"

# Check if origin already exists
$originExists = git remote | Select-String -Pattern "^origin$"

if ($originExists) {
    Write-Host "Origin already exists. Updating URL..." -ForegroundColor Yellow
    git remote set-url origin $remoteUrl
} else {
    Write-Host "Origin does not exist. Adding new origin..." -ForegroundColor Green
    git remote add origin $remoteUrl
}

# Verify the remote was set correctly
Write-Host "`nCurrent git remotes:" -ForegroundColor Cyan
git remote -v



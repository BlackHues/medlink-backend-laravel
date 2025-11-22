# PowerShell script to push code to git
# Run this script from the doctor_backend directory

Write-Host "=== Git Push Script ===" -ForegroundColor Cyan
Write-Host ""

# Check if this is a git repository
if (-not (Test-Path .git)) {
    Write-Host "Error: Not a git repository. Initializing..." -ForegroundColor Red
    git init
    Write-Host ""
}

# Check git status
Write-Host "Current git status:" -ForegroundColor Yellow
git status
Write-Host ""

# Check if remote origin is set
$remoteExists = git remote | Select-String -Pattern "^origin$"
if (-not $remoteExists) {
    Write-Host "Warning: Remote origin not set. Setting it now..." -ForegroundColor Yellow
    git remote add origin https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git
    Write-Host ""
}

# Add all files
Write-Host "Adding all files..." -ForegroundColor Green
git add .
Write-Host ""

# Check if there are changes to commit
$status = git status --porcelain
if ($status) {
    # Get commit message from user or use default
    $commitMessage = Read-Host "Enter commit message (or press Enter for default)"
    if ([string]::IsNullOrWhiteSpace($commitMessage)) {
        $commitMessage = "Update: Push backend code - $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
    }
    
    Write-Host "Committing changes..." -ForegroundColor Green
    git commit -m "$commitMessage"
    Write-Host ""
} else {
    Write-Host "No changes to commit." -ForegroundColor Yellow
    Write-Host ""
}

# Check current branch
$currentBranch = git branch --show-current
if (-not $currentBranch) {
    Write-Host "No branch found. Creating main branch..." -ForegroundColor Yellow
    git branch -M main
    $currentBranch = "main"
}

Write-Host "Current branch: $currentBranch" -ForegroundColor Cyan
Write-Host ""

# Push to remote
Write-Host "Pushing to origin/$currentBranch..." -ForegroundColor Green
Write-Host ""

# Try to push, handle if branch doesn't exist on remote
try {
    git push -u origin $currentBranch
    Write-Host ""
    Write-Host "Successfully pushed to git!" -ForegroundColor Green
} catch {
    Write-Host "Error pushing. You may need to pull first or set upstream." -ForegroundColor Red
    Write-Host "Trying with -u flag to set upstream..." -ForegroundColor Yellow
    git push -u origin $currentBranch --force
}

Write-Host ""
Write-Host "=== Done ===" -ForegroundColor Cyan



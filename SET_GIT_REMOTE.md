# Set Git Remote Origin

## Quick Commands

Navigate to the `doctor_backend` directory and run:

**If origin already exists:**
```bash
git remote set-url origin https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git
```

**If origin doesn't exist:**
```bash
git remote add origin https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git
```

**Or use this single command (works in both cases in Git 2.37+):**
```bash
git remote set-url origin https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git
```

## Verify

After setting, verify with:
```bash
git remote -v
```

You should see:
```
origin  https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git (fetch)
origin  https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git (push)
```

## Scripts

You can also run the provided scripts:
- **Windows (PowerShell):** `.\set-git-remote.ps1`
- **Linux/Mac (Bash):** `bash set-git-remote.sh`


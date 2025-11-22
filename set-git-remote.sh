#!/bin/bash
# Bash script to set git remote origin URL
# Run this script from the doctor_backend directory

REMOTE_URL="https://github.com/alverstonegroupofcompanies/medlink-backend-laravel.git"

# Check if origin already exists
if git remote | grep -q "^origin$"; then
    echo "Origin already exists. Updating URL..."
    git remote set-url origin "$REMOTE_URL"
else
    echo "Origin does not exist. Adding new origin..."
    git remote add origin "$REMOTE_URL"
fi

# Verify the remote was set correctly
echo ""
echo "Current git remotes:"
git remote -v



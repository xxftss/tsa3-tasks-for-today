# Upload TSA3 to GitHub

Run Composer install, local setup and tests first so composer.lock is generated and the application is verified on your PC.

## Browser upload

Run `php tools/package.php github` in the project. Open the printed sibling tsa3-github-... folder → browser-batches → Batch-01. Create a NEW GitHub repository named tsa3-tasks-for-today. Select uploading an existing file.

Enable Hidden items in File Explorer, select the CONTENTS inside Batch-01 and drag them into the repository root. Commit changes, then repeat for any further batch. Do not upload the enclosing Batch folder or only a ZIP.

Check app, bootstrap, config, database, public, resources, routes, storage, tests, tools, artisan, composer.json, composer.lock and README.md. Include .gitignore and .env.example. The real .env, vendor, SQLite, exported SQL, caches and logs should be absent; the helper filters them out. Migrations and seeders satisfy the database-source requirement.

## Git commands

Create an EMPTY repository and replace the identity/username placeholders:

```powershell
git init
git config --local user.name "YOUR NAME"
git config --local user.email "YOUR EMAIL"
git add .
git --no-pager diff --cached --name-only
git commit -m "Complete TSA3 Eloquent task date filtering and profile"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/tsa3-tasks-for-today.git
git push -u origin main
```

Review the staged list before committing. If you see (END), press q. Complete browser authentication if Git opens it. A private repository must be shared with the assessor. Keep a separate live hosted URL; GitHub stores the PHP source rather than running it.

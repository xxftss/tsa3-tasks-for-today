# Host TSA3 on InfinityFree

Finish setup, profile personalization, passing tests and manual date-filter checks first. Compare the sample dataset with your actual TSA1 records before final submission. Use a new empty site/database so the other assessments remain available.

## 1. Database

InfinityFree → hosting account → Control Panel → MySQL Databases. Create a new empty database with suffix tsa3. Keep the exact full database name, MySQL username, MySQL hostname and hosting-account password private. The MySQL hostname is not localhost; the hosting-account password may differ from your dashboard-login password.

Prepare current sample dates and export locally:

```powershell
php artisan demo:refresh-dates
php artisan app:export-mysql
```

Use demo:refresh-dates only when you intend to move recognized sample dates. The full export database/exports/tsa3-data.sql preserves current task/profile records. It contains profile data; keep it private and outside public/ and GitHub.

In hosting phpMyAdmin select the NEW EMPTY database → Import → choose tsa3-data.sql → Import/Go. Confirm tasks and users exist, at least eight tasks span three dates, and users contains exactly one row. Import the full export only once. It deliberately has no DROP TABLE statements and is not an update script for an existing database.

## 2. Prepare a separate production folder

```powershell
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
php artisan key:generate --show
```

Use the portable Composer prefix from START_HERE if needed. The app already sets optimize-autoloader=false; do not add -o. Resolve any oversized-file warning before upload.

Open the printed tsa3-hosting-... folder next to your project. It includes production vendor, root .htaccess and a HOST-ONLY .env placeholder template. Fill that new .env, keeping your local configuration separate:

| Setting | Value |
| --- | --- |
| APP_KEY | Complete generated base64 key printed above |
| APP_URL and ASSET_URL | Exact active domain and working scheme |
| DB_HOST | Hosting MySQL hostname |
| DB_DATABASE | Full prefixed database name |
| DB_USERNAME | MySQL username |
| DB_PASSWORD | Hosting-account password within the supplied quotes |
| PROFILE_FULL_NAME / PROFILE_USERNAME / PROFILE_EMAIL | Your intended developer/profile defaults |
| STUDENT_SECTION | Your section |

The displayed Profile comes from the imported users row. Set the local profile correctly before export; changing the host .env alone does not rewrite that database record. About uses the configured developer name.

Keep APP_ENV=production, APP_DEBUG=false, SESSION_DRIVER=file, CACHE_STORE=file and QUEUE_CONNECTION=sync. Set up HTTPS before using the template's secure cookies. For temporary HTTP testing, use HTTP URLs and secure cookies false; restore HTTPS and secure cookies for the shared site. key:generate --show does not change your local key. Keep .env out of GitHub/screenshots.

## 3. FTP upload

Use an approved FTP client such as FileZilla Client with the host's FTP Details (hostname, username, hosting-account password, port 21). Open the htdocs assigned to this domain; added domains may have their own domain/htdocs folder.

1. Upload the hosting copy's ROOT .htaccess into htdocs FIRST.
2. Upload all CONTENTS of tsa3-hosting-... into htdocs, including vendor and .env. Do not upload the enclosing folder.
3. Preserve public/index.php and public/.htaccess and the runtime directories under storage/framework and bootstrap/cache.
4. Check failed transfers and retry them. Remove only an unused default placeholder index on this fresh site if it intercepts the root URL.

The root rewrite sends requests through public; public/.htaccess sends application routes to Laravel. There is no npm server, queue worker or remote Artisan requirement.

## 4. Check the live pages

Open /, /tasks, /profile and /about. Welcome must show only current Philippine-date tasks. Task List must show every task sorted by date, including the other dates. Profile should display one correct user and About your developer name.

Verify /.env and /storage/logs/laravel.log never display their contents. If secrets are readable, remove the site from public access and correct routing before sharing. Keep APP_DEBUG=false online. Capture the working pages with the real domain visible and save that hosted URL alongside GitHub.

## 5. Optional demonstration on a later date

The actual current day changes; saved task dates do not automatically shift. A later Welcome page with zero records can be correct while Task List still shows all saved tasks.

The export command additionally creates database/exports/tsa3-refresh-demo-dates.sql. This is a SEPARATE optional UPDATE-only file. To intentionally refresh recognized sample dates on an already-initialized hosted database:

1. Open that existing database in hosting phpMyAdmin.
2. Import ONLY tsa3-refresh-demo-dates.sql.
3. Reload Welcome and Task List.

This matches known sample IDs AND titles, uses the current Philippine date via UTC+08:00, and preserves titles/statuses/custom rows/profile. It does not create or drop tables. Review intended TSA1 dates before using it. Do not re-import tsa3-data.sql into an existing database to refresh dates.

Restore local development tools with composer install after production preparation. Local SQLite and hosted MySQL are independent and do not synchronize automatically.

## Common problems

- 500: inspect the private log; check host-only .env, PHP requirements, complete vendor uploads and writable runtime directories.
- Database error: check the exact hostname, prefixed database/user and hosting-account password.
- Welcome empty: compare the real Philippine date with stored task_date values before assuming an error; optionally refresh known demo dates as above.
- Wrong profile: fix the stored users row (or correct it locally before the initial export); changing .env alone does not change an existing row.
- Missing class: inspect FTP failures and an accidentally oversized optimized autoloader.
- CSS missing: check public/css/app.css, root rewrite and the domain/HTTPS values.

Official host reference: https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578

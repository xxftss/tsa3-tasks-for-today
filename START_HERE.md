# TSA3 setup and submission

This assessment's application has four public display pages: Welcome with only today's tasks, Task List with every date, Profile with one database user, and About identifying the developer. Keep it in its own folder alongside the other assessments.

Important: TSA3 says to use TSA1's same data. TSA1 was not attached, so this ZIP supplies eight SAMPLE tasks and a placeholder profile email. Review app/Support/DemoData.php and your profile values against TSA1 before final submission.

## 1. Extract into a separate project folder

Save IT0049_TSA3_Tasks_For_Today.zip in Downloads. In PowerShell run each command separately:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\Projects" -Force
Expand-Archive -LiteralPath "$env:USERPROFILE\Downloads\IT0049_TSA3_Tasks_For_Today.zip" -DestinationPath "$env:USERPROFILE\Projects\tsa3-tasks"
Set-Location "$env:USERPROFILE\Projects\tsa3-tasks"
Test-Path .\artisan
```

The result must be True. Use a new empty target if that folder already contains work you need. Open START_HERE.html in the new folder for this guide in a browser.

## 2. Check tools

```powershell
php -v
composer --version
php tools/check-requirements.php
```

The app targets PHP 8.2–8.5. Reuse the installations working for your other projects. If php is missing from PATH but XAMPP exists:

```powershell
$env:Path = "C:\xampp\php;" + $env:Path
php -v
```

If required extensions are disabled, make a personal ini:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\LaravelTools" -Force
php tools/configure-windows-php.php "$env:USERPROFILE\LaravelTools"
$env:PHPRC = "$env:USERPROFILE\LaravelTools"
php --ini
php tools/check-requirements.php
```

Repeat PATH/PHPRC in any new terminal if needed. For missing Composer, download its official portable PHAR into LaravelTools:

```powershell
Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile "$env:USERPROFILE\LaravelTools\composer.phar"
php "$env:USERPROFILE\LaravelTools\composer.phar" --version
```

Create LaravelTools first if you did not use the earlier helper. Replace every later composer command with the portable prefix if needed, for example `php "$env:USERPROFILE\LaravelTools\composer.phar" install`.

## 3. Install and configure your details

```powershell
composer install
php tools/setup.php
notepad .env
```

In .env, set PROFILE_USERNAME, PROFILE_FULL_NAME, PROFILE_EMAIL and STUDENT_SECTION. Your name and username are prefilled; dhave@example.test is a placeholder email, not a verified real address. Save and close Notepad, then:

```powershell
php artisan optimize:clear
php artisan db:seed --class=UserSeeder
php artisan test
```

On first setup there are eight sample tasks across three dates and exactly one user. The first Composer installation generates composer.lock, which belongs in GitHub. No separate composer create-project or npm build is needed.

The preparation environment had no PHP runtime; the feature tests have not been executed there. Run them on your PC, stop on a failure and keep the full error output before continuing.

## 4. Start the application

```powershell
php artisan serve --host=127.0.0.1 --port=8002
```

Keep the terminal running. Open http://127.0.0.1:8002. This port keeps TSA3 separate from your other local applications.

## 5. Check all four pages

| Page | Expected first-seed result |
| --- | --- |
| Welcome / | Only today's three SAMPLE tasks; every row has today's Philippine date |
| Task List /tasks | All eight SAMPLE tasks, sorted earliest to latest date |
| Profile /profile | The one stored username, full name and configured email |
| About /about | Your name identified as the developer |

Compare Welcome and Task List: tasks from yesterday and tomorrow must appear only in the full Task List. Pending and done tasks can both appear on Welcome if scheduled today. The filter uses task_date, not creation time.

If you demonstrate on a later day, the saved dates will not move automatically. An empty current-day list can be correct. In a second PowerShell in the project folder, intentionally refresh the known sample dates when appropriate:

```powershell
php artisan demo:refresh-dates
```

Reload both task pages. This only targets recognized sample ID/title pairs; review actual TSA1 dates before shifting them.

## 6. Save screenshot evidence

Use Windows+Shift+S → Paint → Ctrl+V → Save PNG. Keep the URL visible. Suggested pictures:

1. Setup/migrations and passing test summary.
2. Welcome showing only today's rows and current date.
3. Task List showing every task and all three dates in order.
4. Profile showing the database user.
5. About identifying you as developer.
6. GitHub raw project and live hosted pages.

The handout explicitly requires GitHub and hosted URLs; this is a suggested screenshot checklist, not a teacher-specified screenshot count. Keep credentials, .env and private database data out of screenshots.

## 7. Upload the raw source to GitHub

Open a second PowerShell (repeat PATH/PHPRC if needed):

```powershell
Set-Location "$env:USERPROFILE\Projects\tsa3-tasks"
php tools/package.php github
explorer "$env:USERPROFILE\Projects"
```

Open the new tsa3-github-... folder → browser-batches → Batch-01. Create a NEW repository named tsa3-tasks-for-today. Choose uploading an existing file, drag the CONTENTS of Batch-01 into the repository root, and commit. Repeat for every batch. Do not upload the enclosing Batch folder or only the ZIP.

Enable Hidden items in File Explorer and verify .env.example and .gitignore were included. Check artisan, composer.json, composer.lock, app, bootstrap, config, database, public, resources, routes, storage, tests, tools and README.md. The real .env, vendor, SQLite, exports, caches and logs should be absent. See docs/GITHUB.html for Git commands.

## 8. Host it

Follow docs/HOSTING_INFINITYFREE.html. Create a new empty MySQL database and prepare the export locally:

```powershell
php artisan demo:refresh-dates
php artisan app:export-mysql
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
```

Refresh sample dates only when intended. Import database/exports/tsa3-data.sql ONCE into the new empty database through phpMyAdmin. The hosting package contains a host-only .env template and root .htaccess; fill its key/domain/MySQL credentials. Upload the root rewrite FIRST, then all contents into the correct domain's htdocs, preserving public/.htaccess. Keep APP_DEBUG=false online.

On a LATER demonstration day, the optional tsa3-refresh-demo-dates.sql can be imported against an existing hosted database to shift recognized sample dates around the current Philippine day. Do not re-import the full table-creation export into an existing database. The hosting guide explains both files.

Check Welcome versus Task List on the hosted URL, Profile and About. Confirm /.env and /storage/logs/laravel.log never display file contents. Save screenshots and the hosted link. Restore local test dependencies with composer install after production preparation.

## 9. Submit and keep a backup

Submit the raw-source GitHub URL and live hosted URL, with the matching source/data. Compare the sample dataset against TSA1 before submission because the original TSA1 records were not attached here.

Keep the ZIP, complete project, screenshots and both URLs. Back up .env and database/database.sqlite privately; GitHub excludes them. Your other assessment folders and submissions stay separate.

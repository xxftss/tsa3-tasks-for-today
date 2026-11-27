# Tasks for Today TSA3

IT0049 TSA3: four public Laravel pages backed by Eloquent, migrations and seeders. Welcome shows only today's tasks, Task List shows every task ordered by date, Profile displays the single user record, and About identifies the developer.

## Source-data assumption

TSA3 explicitly says its data should match TSA1. The TSA1 file/data was not supplied. This build therefore supplies eight SAMPLE tasks across yesterday/today/tomorrow and one profile user. The sample titles/statuses are in app/Support/DemoData.php. Match them to your actual TSA1 records before final submission if your instructor compares the datasets. The email dhave@example.test is a placeholder; replace it with your intended profile email.

## Install and run

Requirements: PHP 8.2–8.5 with the standard Laravel extensions, PDO SQLite locally, PDO MySQL for hosting, and Composer 2. The project uses Laravel 12 for the existing PHP 8.2 setup. Its CSS is local and needs no Node/npm build.

Open PowerShell in the extracted project containing artisan:

```powershell
php tools/check-requirements.php
composer install
php tools/setup.php
php artisan test
php artisan serve --host=127.0.0.1 --port=8002
```

Open http://127.0.0.1:8002. Port 8002 keeps this project separate from the earlier applications on 8000/8001.

The ZIP contains the application source. Composer installs dependencies and generates composer.lock on its first run. Setup creates .env, an application key and SQLite, then migrates/seeds. Commit the generated lock file with the source. Repeated task seeding preserves existing task dates/content and does not duplicate IDs; the profile seeder updates the one profile from .env and refuses to silently delete extra users.

PHP/dependency installation was unavailable in the authoring environment. Structural checks were performed, but the 17 supplied Laravel feature tests have NOT been run here. Run them on your PC and keep the full error if anything fails.

## Required schema

| Table | Fields |
| --- | --- |
| tasks | id, title, status default pending, task_date, created_at, updated_at |
| users | id, username unique, full_name, email |

Task casts task_date to a date. User is an Eloquent profile model without timestamps because the specified users schema does not include them. TaskSeeder inserts eight sample tasks on three dates relative to the initial seed day, including that day. UserSeeder supplies exactly one user and validates the configured profile values.

## Pages and retrieval

| URL | Controller/view | Data |
| --- | --- | --- |
| / | PageController::welcome / welcome | Task::forToday()->orderBy('id')->get() |
| /tasks | TaskController::index / tasks.index | Every task, ordered by task_date ascending and then id |
| /profile | ProfileController::index / profile | User::firstOrFail() |
| /about | PageController::about / about | Static project/developer information |

The reusable Eloquent scope is:

```php
public function scopeForToday(Builder $query): Builder
{
    return $query->whereDate('task_date', today()->toDateString());
}
```

This filters task_date, not created_at, and includes both pending and done tasks scheduled for today. The main page queries use Eloquent models rather than raw SQL or the DB Query Builder. The two task pages use distinct Blade views and a shared task-table partial. All model text is escaped. Empty lists have clear messages.

## Profile and developer details

Edit .env:

```dotenv
PROFILE_USERNAME=deybhenley
PROFILE_FULL_NAME="Dhave Henley Munar"
PROFILE_EMAIL=YOUR_INTENDED_PROFILE_EMAIL
STUDENT_SECTION=YOUR_SECTION
```

Use a valid email address. Then refresh the single database profile:

```powershell
php artisan optimize:clear
php artisan db:seed --class=UserSeeder
```

Profile renders the stored User model, not a hardcoded card. About uses the configured developer name. Update config/profile.php defaults as well if you want a clone without your private .env to display different default student information.

## Today and demonstration dates

The application timezone is Asia/Manila, set in config/app.php. Seeder dates are relative to the day the database is FIRST populated. Later, the real current day advances while saved task dates stay fixed; an empty Welcome page can therefore be correct.

To deliberately move only recognized sample task dates around the current day:

```powershell
php artisan demo:refresh-dates
```

The command matches both sample IDs and titles, keeps their titles/statuses, and leaves custom tasks and profile data alone. It is a manual demonstration tool, not something run on public requests. If you replace the sample data with actual TSA1 records, review their intended dates before using it.

For an existing hosted MySQL database without shell access, the export command also produces a SEPARATE optional tsa3-refresh-demo-dates.sql. Importing that optional file updates recognized sample dates using the current Philippine date (UTC+08:00). It does not recreate tables. Do not re-import the full initial-install export into an existing database.

## Tests

Run php artisan test. The 17 tests cover minimum seed data/date spread, exactly one profile, all public pages, only-today filtering, both statuses, task_date versus created_at, chronological ordering, Philippine/UTC date boundaries, empty states, stored profile data, developer identification, database default status, idempotent seeding, profile updates without duplicates, username uniqueness, escaped text, demo-date refresh and MySQL export/date encoding.

Tests force a separate in-memory SQLite database and controlled dates. They do not modify the normal local database. Also manually compare Welcome's current-day rows against the full Task List and capture evidence.

## GitHub and hosting

After successful setup/tests:

```powershell
php tools/package.php github
```

The sibling tsa3-github-<timestamp> folder has raw-source and browser-batches/Batch-01, etc. Upload each batch's CONTENTS into the repository root. The helper includes composer.lock, migrations and seeders while excluding .env, vendor, SQLite, SQL exports, logs and caches. See docs/GITHUB.html.

For hosting:

```powershell
php artisan demo:refresh-dates
php artisan app:export-mysql
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
```

Use demo:refresh-dates only when intentionally refreshing the known sample dates. Import database/exports/tsa3-data.sql once into a NEW EMPTY MySQL database. It includes the current task/profile records, so keep personal data private and do not publish the SQL. The hosting package includes vendor, root rewrite and a host-only .env template. Fill the domain/key/MySQL settings, upload root .htaccess first and preserve public/.htaccess. Full instructions and optional later date-refresh SQL are in docs/HOSTING_INFINITYFREE.html.

Restore local tests with composer install after production preparation. Local SQLite and hosted MySQL are independent and do not automatically synchronize. Submit a raw-source GitHub URL and a working hosted URL, with source and live behavior matched.

## Guides

- START_HERE.html: beginner extraction, setup, checks and submission.
- docs/GITHUB.html: source upload by browser or Git.
- docs/HOSTING_INFINITYFREE.html: production settings, database import and FTP.
- docs/SCREENSHOTS.html: suggested evidence.
- docs/REQUIREMENTS.html: mapping and the unverified TSA1 dataset assumption.

References: https://laravel.com/docs/12.x/eloquent#query-scopes and https://laravel.com/docs/12.x/queries#where-date-where-month-where-day-where-year-where-time.

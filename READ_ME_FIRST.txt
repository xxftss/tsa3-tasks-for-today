IT0049 TSA3 Tasks for Today

Open START_HERE.html for setup, screenshots, GitHub and hosting.

IMPORTANT: TSA3 says to match TSA1 data. TSA1 was not attached.
Eight SAMPLE tasks and a placeholder email are supplied; compare them to TSA1 before final submission.

Inside this project run:
  php tools/check-requirements.php
  composer install
  php tools/setup.php
  php artisan test
  php artisan serve --host=127.0.0.1 --port=8002

Four public pages: /, /tasks, /profile, /about.
Welcome filters task_date to today in Philippine time.
Task List shows all tasks ordered by date.
Edit .env profile settings, clear config, and seed UserSeeder to store your details.

GitHub packaging: php tools/package.php github
Optional sample-date refresh: php artisan demo:refresh-dates
Hosting guide: docs/HOSTING_INFINITYFREE.html

17 feature tests are supplied but were NOT executed in the preparation environment.
Keep .env, SQLite, SQL exports and logs private.

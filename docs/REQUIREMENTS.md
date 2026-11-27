# TSA3 requirement mapping

| Requirement | Implementation |
| --- | --- |
| Tasks schema | title, status default pending, task_date and timestamps migration |
| Users schema | unique username, full_name and email migration |
| At least eight tasks / three dates / today | Eight sample DemoData entries seeded relative to first population day |
| Exactly one user | UserSeeder updates one row, creates it if absent, and refuses to delete extra users silently |
| Task and User Eloquent models | app/Models/Task.php and User.php |
| Welcome only today | Task::forToday scope filtering task_date |
| Full Task List ordered by date | Eloquent orderBy(task_date), then id; every record retrieved |
| Profile from database | ProfileController retrieves User::firstOrFail |
| Static developer About | about.blade.php with configured developer identity |
| Shared Eloquent layer / distinct views | Separate Welcome, Task List, Profile and About views; shared task-table partial |
| Raw source/database source | Complete app, migrations/seeders, generated composer.lock and source packaging |
| Setup and live hosted link | README, setup/hosting guides and production packaging |

Unverified requirement: TSA3 says its underlying dataset must match TSA1. TSA1 was not provided, so the supplied eight sample tasks and placeholder email cannot be claimed identical to it. Compare/replace app/Support/DemoData.php and profile settings with the original data before final submission.

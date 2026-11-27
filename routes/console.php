<?php
use App\Services\DemoDates;
use App\Services\MySqlExport;
use Illuminate\Support\Facades\Artisan;
Artisan::command('demo:refresh-dates', function () {
 $count = app(DemoDates::class)->refresh();
 $this->info('Refreshed dates on '.$count.' recognized sample tasks. Titles, statuses and custom records were kept.');
})->purpose('Explicitly move only recognized demo task dates around today');
Artisan::command('app:export-mysql', function () {
 $path = app(MySqlExport::class)->export();
 $this->info('MySQL initial-install export: '.$path);
 $this->info('Optional hosted demo date refresh SQL: '.database_path('exports/tsa3-refresh-demo-dates.sql'));
 $this->warn('Import the full export once into a new empty database. Do not place SQL under public/ or publish personal data.');
})->purpose('Export the Eloquent records for initial MySQL hosting');

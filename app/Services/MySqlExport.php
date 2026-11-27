<?php
namespace App\Services;
use App\Models\Task;
use App\Models\User;
use App\Support\DemoData;
use Illuminate\Support\Facades\DB;
class MySqlExport
{
 public function export(?string $destination = null): string {
  $sql = "-- TSA3 initial hosting export. Import once into a NEW EMPTY database.\nSET NAMES utf8mb4;\n\n";
  $sql .= "CREATE TABLE `tasks` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `title` VARCHAR(255) NOT NULL, `status` VARCHAR(20) NOT NULL DEFAULT 'pending', `task_date` DATE NOT NULL, `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL, KEY `tasks_task_date_index` (`task_date`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `users` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `username` VARCHAR(100) NOT NULL UNIQUE, `full_name` VARCHAR(255) NOT NULL, `email` VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n";
  DB::transaction(function () use (&$sql) {
   foreach (['tasks' => Task::orderBy('id')->get(), 'users' => User::orderBy('id')->get()] as $table => $records) {
    if ($records->isEmpty()) { continue; }
    $columns = array_keys($records->first()->getAttributes()); $values = [];
    foreach ($records as $record) {
     $fields = [];
     foreach ($columns as $column) {
      $value = $column === 'task_date' ? $record->task_date->toDateString() : $record->getRawOriginal($column);
      $fields[] = $column === 'id' ? (string) (int) $value : $this->literal($value);
     }
     $values[] = '('.implode(', ', $fields).')';
    }
    $sql .= 'INSERT INTO `'.$table.'` (`'.implode('`, `', $columns).'`) VALUES'."\n".implode(",\n", $values).";\n\n";
   }
  });
  $path = $destination ?? database_path('exports/tsa3-data.sql');
  if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0700, true) && ! is_dir(dirname($path))) { throw new \RuntimeException('Cannot create export directory.'); }
  if (file_put_contents($path, $sql) === false) { throw new \RuntimeException('Cannot write export.'); }
  $refresh = "-- OPTIONAL DEMO DATE REFRESH ONLY. Run against an EXISTING TSA3 database if desired.\n-- Updates recognized sample IDs AND matching titles, not custom tasks or profile data.\n-- Philippine date is UTC+08:00; no named server timezone table is needed.\n";
  foreach (DemoData::tasks() as $task) {
   $refresh .= 'UPDATE `tasks` SET `task_date` = DATE_ADD(DATE(UTC_TIMESTAMP() + INTERVAL 8 HOUR), INTERVAL '.(int) $task['offset'].' DAY) WHERE `id` = '.(int) $task['id'].' AND `title` = '.$this->literal($task['title']).";\n";
  }
  if (file_put_contents(dirname($path).'/tsa3-refresh-demo-dates.sql', $refresh) === false) { throw new \RuntimeException('Cannot write optional demo refresh SQL.'); }
  return $path;
 }
 private function literal(mixed $value): string {
  if ($value === null) { return 'NULL'; }
  if ((string) $value === '') { return "''"; }
  return 'CONVERT(0x'.bin2hex((string) $value).' USING utf8mb4)';
 }
}

<?php
namespace Tests\Feature;
use App\Models\Task;
use App\Models\User;
use App\Services\MySqlExport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ExportTest extends TestCase
{
 use RefreshDatabase;
 public function test_export_keeps_task_dates_and_single_profile_and_safely_encodes_text(): void {
  Task::create(['title' => "O'Neil \\ task", 'status' => 'pending', 'task_date' => '2031-05-14']);
  User::create(['username' => 'sample.user', 'full_name' => 'Sample User', 'email' => 'sample@example.test']);
  $path = storage_path('framework/testing/export-test.sql');
  app(MySqlExport::class)->export($path);
  try {
   $sql = file_get_contents($path);
   $this->assertStringContainsString('CREATE TABLE `tasks`', $sql); $this->assertStringContainsString('CREATE TABLE `users`', $sql);
   $this->assertStringContainsString('CONVERT(0x'.bin2hex("O'Neil \\ task").' USING utf8mb4)', $sql);
   $this->assertStringContainsString('CONVERT(0x'.bin2hex('2031-05-14').' USING utf8mb4)', $sql);
   $this->assertStringNotContainsString('DROP TABLE', $sql);
   $refresh = file_get_contents(dirname($path).'/tsa3-refresh-demo-dates.sql');
   $this->assertStringContainsString('UTC_TIMESTAMP() + INTERVAL 8 HOUR', $refresh);
   $this->assertStringContainsString('AND `title` =', $refresh); $this->assertStringNotContainsString('CREATE TABLE', $refresh);
  } finally {
   foreach ([$path, dirname($path).'/tsa3-refresh-demo-dates.sql'] as $file) { if (is_file($file)) { unlink($file); } }
  }
 }
}

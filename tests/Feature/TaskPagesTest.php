<?php
namespace Tests\Feature;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\TaskSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;
class TaskPagesTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); Carbon::setTestNow(Carbon::create(2031, 5, 14, 12, 0, 0, 'Asia/Manila')); }
 protected function tearDown(): void { Carbon::setTestNow(); parent::tearDown(); }
 private function task(string $title, string $date, string $status = 'pending'): Task {
  return Task::create(['title' => $title, 'task_date' => $date, 'status' => $status]);
 }
 public function test_seeder_supplies_at_least_eight_tasks_three_dates_today_and_one_user(): void {
  $this->seed(); $tasks = Task::all();
  $this->assertGreaterThanOrEqual(8, $tasks->count());
  $dates = $tasks->map(fn ($task) => $task->task_date->toDateString())->unique()->values();
  $this->assertGreaterThanOrEqual(3, $dates->count()); $this->assertContains('2031-05-14', $dates->all());
  $this->assertDatabaseCount('users', 1);
 }
 public function test_all_four_required_pages_are_public(): void {
  $this->seed();
  foreach (['/', '/tasks', '/profile', '/about'] as $url) { $this->get($url)->assertOk(); }
 }
 public function test_welcome_includes_only_today_and_includes_both_statuses(): void {
  $this->task('Yesterday only', '2031-05-13');
  $this->task('Today pending', '2031-05-14');
  $this->task('Today done', '2031-05-14', 'done');
  $this->task('Tomorrow only', '2031-05-15');
  $this->get('/')->assertOk()->assertSee('Today pending')->assertSee('Today done')
   ->assertDontSee('Yesterday only')->assertDontSee('Tomorrow only')
   ->assertViewHas('tasks', fn ($tasks) => $tasks->pluck('title')->all() === ['Today pending', 'Today done']);
 }
 public function test_welcome_filters_task_date_instead_of_created_at(): void {
  $oldCreation = $this->task('Scheduled today created earlier', '2031-05-14');
  $oldCreation->forceFill(['created_at' => '2031-01-01 00:00:00'])->save();
  $this->task('Created today scheduled later', '2031-05-20');
  $this->get('/')->assertSee('Scheduled today created earlier')->assertDontSee('Created today scheduled later');
 }
 public function test_task_list_returns_every_record_in_date_order_with_stable_id_ties(): void {
  $future = $this->task('Future first inserted', '2031-05-16');
  $today = $this->task('Middle date', '2031-05-14');
  $past = $this->task('Past last inserted', '2031-05-10');
  $same = $this->task('Middle date second row', '2031-05-14', 'done');
  $this->get('/tasks')->assertOk()->assertViewHas('tasks', fn ($tasks) => $tasks->pluck('id')->all() === [$past->id, $today->id, $same->id, $future->id])
   ->assertSeeInOrder(['Past last inserted', 'Middle date', 'Middle date second row', 'Future first inserted']);
 }
 public function test_philippine_today_is_used_when_utc_is_still_the_previous_date(): void {
  $this->task('Philippine date task', '2031-05-15'); $this->task('Previous UTC date task', '2031-05-14');
  Carbon::setTestNow(Carbon::create(2031, 5, 14, 16, 30, 0, 'UTC'));
  $this->get('/')->assertViewHas('today', fn ($date) => $date->toDateString() === '2031-05-15')
   ->assertSee('Philippine date task')->assertDontSee('Previous UTC date task');
 }
 public function test_welcome_has_a_clear_empty_today_state(): void {
  $this->task('Not today', '2031-06-01');
  $this->get('/')->assertOk()->assertSee('No tasks scheduled for today.')->assertDontSee('Not today');
 }
 public function test_task_list_has_a_clear_empty_state(): void {
  $this->get('/tasks')->assertOk()->assertSee('No tasks have been added yet.');
 }
 public function test_profile_displays_the_eloquent_user_record_not_just_configuration(): void {
  $user = User::create(['username' => 'stored.username', 'full_name' => 'Stored Record Name', 'email' => 'stored@example.test']);
  config(['profile.full_name' => 'Different Configuration Name']);
  $this->get('/profile')->assertOk()->assertSee($user->username)->assertSee($user->full_name)->assertSee($user->email)
   ->assertViewHas('user', fn ($record) => $record instanceof User && $record->is($user));
 }
 public function test_about_identifies_the_configured_developer_without_needing_database_records(): void {
  config(['profile.full_name' => 'Dhave Henley Munar']);
  $this->get('/about')->assertOk()->assertSee('Dhave Henley Munar')->assertSee('Technical Summative Assessment 3');
 }
 public function test_task_status_defaults_to_pending_in_the_database(): void {
  $task = Task::create(['title' => 'Database default test', 'task_date' => '2031-05-14']);
  $this->assertSame('pending', $task->fresh()->status);
 }
 public function test_repeated_seeding_preserves_task_dates_and_keeps_exactly_one_profile(): void {
  $this->seed(); $count = Task::count(); $task = Task::orderBy('id')->firstOrFail();
  $task->update(['title' => 'Keep edited title']); $oldDate = $task->fresh()->task_date->toDateString();
  Carbon::setTestNow(Carbon::create(2031, 5, 21, 12, 0, 0, 'Asia/Manila'));
  $this->seed();
  $this->assertSame($count, Task::count()); $this->assertDatabaseCount('users', 1);
  $this->assertSame('Keep edited title', $task->fresh()->title); $this->assertSame($oldDate, $task->fresh()->task_date->toDateString());
 }
 public function test_profile_settings_update_the_single_record_without_creating_a_second_user(): void {
  $this->seed(UserSeeder::class);
  config(['profile.username' => 'changed.username', 'profile.full_name' => 'Updated Student', 'profile.email' => 'updated@example.test']);
  $this->seed(UserSeeder::class);
  $this->assertDatabaseCount('users', 1); $this->assertDatabaseHas('users', ['username' => 'changed.username', 'email' => 'updated@example.test']);
 }
 public function test_username_has_a_database_unique_constraint(): void {
  User::create(['username' => 'unique.user', 'full_name' => 'One', 'email' => 'one@example.test']);
  $this->expectException(\Illuminate\Database\QueryException::class);
  User::create(['username' => 'unique.user', 'full_name' => 'Two', 'email' => 'two@example.test']);
 }
 public function test_task_and_profile_text_is_escaped_in_blade(): void {
  $this->task('<script>alert(1)</script>', '2031-05-14');
  User::create(['username' => 'safe.user', 'full_name' => '<script>alert(2)</script>', 'email' => 'safe@example.test']);
  $this->get('/')->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
  $this->get('/profile')->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(2)</script>', false);
 }
 public function test_explicit_demo_refresh_keeps_custom_records_and_other_fields(): void {
  $this->seed(TaskSeeder::class);
  $demo = Task::findOrFail(3); $demo->update(['status' => 'done']);
  $custom = $this->task('Custom task keep its date', '2031-05-01');
  Carbon::setTestNow(Carbon::create(2031, 7, 20, 12, 0, 0, 'Asia/Manila'));
  app(\App\Services\DemoDates::class)->refresh();
  $this->assertSame('2031-07-20', $demo->fresh()->task_date->toDateString());
  $this->assertSame('done', $demo->fresh()->status); $this->assertSame('2031-05-01', $custom->fresh()->task_date->toDateString());
 }
}

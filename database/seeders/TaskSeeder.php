<?php
namespace Database\Seeders;
use App\Models\Task;
use App\Support\DemoData;
use Illuminate\Database\Seeder;
class TaskSeeder extends Seeder
{
 public function run(): void {
  foreach (DemoData::tasks() as $data) {
   Task::unguarded(fn () => Task::firstOrCreate(['id' => $data['id']], [
    'title' => $data['title'], 'status' => $data['status'], 'task_date' => today()->addDays($data['offset'])->toDateString(),
   ]));
  }
 }
}

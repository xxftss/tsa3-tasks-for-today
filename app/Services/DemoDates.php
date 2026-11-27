<?php
namespace App\Services;
use App\Models\Task;
use App\Support\DemoData;
use Illuminate\Support\Facades\DB;
class DemoDates
{
 public function refresh(): int {
  return DB::transaction(function () {
   $count = 0;
   foreach (DemoData::tasks() as $data) {
    $count += Task::whereKey($data['id'])->where('title', $data['title'])->update(['task_date' => today()->addDays($data['offset'])->toDateString()]);
   }
   return $count;
  });
 }
}

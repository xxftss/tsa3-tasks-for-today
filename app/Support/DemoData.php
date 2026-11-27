<?php
namespace App\Support;
class DemoData
{
 public static function tasks(): array {
  return [
   ['id' => 1, 'title' => 'Review previous notes', 'status' => 'done', 'offset' => -1],
   ['id' => 2, 'title' => 'Organize downloads', 'status' => 'done', 'offset' => -1],
   ['id' => 3, 'title' => 'Buy groceries', 'status' => 'pending', 'offset' => 0],
   ['id' => 4, 'title' => 'Submit report', 'status' => 'pending', 'offset' => 0],
   ['id' => 5, 'title' => 'Fix login bug', 'status' => 'done', 'offset' => 0],
   ['id' => 6, 'title' => 'Prepare presentation', 'status' => 'pending', 'offset' => 1],
   ['id' => 7, 'title' => 'Review the next lesson', 'status' => 'pending', 'offset' => 1],
   ['id' => 8, 'title' => 'Back up project files', 'status' => 'pending', 'offset' => 1],
  ];
 }
}

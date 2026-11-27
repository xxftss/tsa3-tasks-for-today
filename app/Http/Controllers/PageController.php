<?php
namespace App\Http\Controllers;
use App\Models\Task;
class PageController extends Controller
{
 public function welcome() {
  $tasks = Task::forToday()->orderBy('id')->get();
  return view('welcome', ['tasks' => $tasks, 'today' => today()]);
 }
 public function about() { return view('about'); }
}

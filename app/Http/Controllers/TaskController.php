<?php
namespace App\Http\Controllers;
use App\Models\Task;
class TaskController extends Controller
{
 public function index() {
  return view('tasks.index', ['tasks' => Task::orderBy('task_date')->orderBy('id')->get()]);
 }
}

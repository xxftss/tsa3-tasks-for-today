<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
class Task extends Model
{
 protected $fillable = ['title', 'status', 'task_date'];
 protected function casts(): array { return ['task_date' => 'date:Y-m-d']; }
 public function scopeForToday(Builder $query): Builder {
  return $query->whereDate('task_date', today()->toDateString());
 }
}

@extends('layouts.app')
@section('title', 'Task List')
@section('content')
<div class="page-heading"><div><p class="eyebrow">THE COMPLETE SCHEDULE</p><h1>Every task<span class="dot">.</span></h1><p>{{ $tasks->count() }} tasks, ordered from earliest to latest date.</p></div><a class="button secondary" href="{{ route('home', [], false) }}">Back to today</a></div><section class="panel"><div class="panel-heading"><h2>Task List</h2><span class="subtle">All dates</span></div>@include('components.task-table', ['emptyMessage' => 'No tasks have been added yet.'])</section>
@endsection

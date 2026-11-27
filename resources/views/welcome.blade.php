@extends('layouts.app')
@section('title', 'Welcome')
@section('content')
<div class="page-heading"><div><p class="eyebrow">{{ $today->format('l, F j, Y') }} · PHILIPPINE TIME</p><h1>A little focus<br>for today<span class="dot">.</span></h1><p>The tasks scheduled for {{ $today->format('F j') }}, all in one place.</p></div><a class="button secondary" href="{{ route('tasks.index', [], false) }}">View every task ↗</a></div>
<div class="stats"><div><span>TODAY'S TASKS</span><strong>{{ $tasks->count() }}</strong></div><div><span>PENDING TODAY</span><strong>{{ $tasks->where('status', 'pending')->count() }}</strong></div><div><span>DONE TODAY</span><strong>{{ $tasks->where('status', 'done')->count() }}</strong></div></div>
<section class="panel"><div class="panel-heading"><h2>Today's schedule</h2><span class="subtle">{{ $today->format('M j, Y') }}</span></div>@include('components.task-table', ['emptyMessage' => 'No tasks scheduled for today.'])</section><p class="subtle page-note">Looking for an earlier task or planning ahead? The Task List includes every scheduled date.</p>
@endsection

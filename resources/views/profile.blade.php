@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="page-heading"><div><p class="eyebrow">THE PERSON BEHIND THE LIST</p><h1>Profile<span class="dot">.</span></h1><p>A little introduction.</p></div></div><section class="panel profile-card"><div class="avatar-monogram" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->full_name, 0, 1)) }}</div><div><p class="eyebrow">USER #{{ $user->id }}</p><h2>{{ $user->full_name }}</h2><p class="subtle">BS Information Technology</p><dl class="metadata"><div><dt>Username</dt><dd>{{ $user->username }}</dd></div><div><dt>Email</dt><dd><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></dd></div></dl><p class="subtle">IT0049 · Web System Technologies</p></div></section>
@endsection

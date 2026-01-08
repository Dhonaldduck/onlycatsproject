@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">
    👋 Welcome back, {{ auth()->user()->name }}
</h2>

<p class="text-muted mb-4">
    Manage your rescue and adoption activities from here.
</p>

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:70vh;">
    <div class="card auth-card">

        <h3 class="fw-bold text-center mb-2">
            Login to <span style="color:#D77A2B">OnlyCats</span>
        </h3>
        <p class="text-muted text-center mb-4">
            Welcome back! Please login to your account.
        </p>

        {{-- ✅ ERROR LOGIN --}}
        @if ($errors->any())
            <div class="alert alert-danger text-center mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="you@email.com"
                       value="{{ old('email') }}"
                       required autofocus>
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="********"
                       required>
            </div>

            <button type="submit" class="btn btn-orange w-100 mb-3">
                Login
            </button>

            <div class="text-center">
                <span class="text-muted">Don't have an account?</span>
                <a href="{{ route('register') }}" class="fw-semibold" style="color:#D77A2B">
                    Create an account
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

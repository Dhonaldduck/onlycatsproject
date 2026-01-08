@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:80vh;">
    <div class="card auth-card">
        <h3 class="fw-bold text-center mb-2">
            Create <span style="color:#D77A2B">OnlyCats</span> Account
        </h3>
        <p class="text-muted text-center mb-4">
            Join us and help save cats’ lives 🐾
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Your full name"
                       required>
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="you@email.com"
                       required>
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Create password"
                       required>
            </div>

            {{-- Confirm Password --}}
            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Repeat password"
                       required>
            </div>

            <button class="btn btn-orange w-100 mb-3">
                Register
            </button>

            <div class="text-center">
                <span class="text-muted">Already have an account?</span>
                <a href="{{ route('login') }}" class="fw-semibold" style="color:#D77A2B">
                    Login here
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

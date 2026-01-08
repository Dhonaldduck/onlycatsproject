@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">
    My <span style="color:#D77A2B">Dashboard</span>
</h2>

<div class="row g-4">

    {{-- Rescued Cats --}}
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <h6 class="text-muted">My Rescues</h6>
            <h2 class="fw-bold">{{ $rescuedCats }}</h2>
        </div>
    </div>

    {{-- Total Adoption --}}
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <h6 class="text-muted">Adoption Requests</h6>
            <h2 class="fw-bold">{{ $totalAdoptions }}</h2>
        </div>
    </div>

    {{-- Pending --}}
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <h6 class="text-muted">Pending</h6>
            <h2 class="fw-bold text-warning">{{ $pendingAdoptions }}</h2>
        </div>
    </div>

    {{-- Approved --}}
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <h6 class="text-muted">Approved</h6>
            <h2 class="fw-bold text-success">{{ $approvedAdoptions }}</h2>
        </div>
    </div>

</div>

<div class="row mt-5">
    <div class="col-md-6 mb-3">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-2">Rescue a Cat 🐱</h5>
            <p class="text-muted">
                Found a cat in need? Report and help them get medical care.
            </p>
            <a href="{{ route('user.rescue.create') }}" class="btn btn-orange">

                Report Rescue
            </a>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-2">Adopt a Cat ❤️</h5>
            <p class="text-muted">
                Browse cats that are ready for adoption.
            </p>
            <a href="{{ route('user.adoption.index') }}" class="btn btn-outline-orange">

                View Cats
            </a>
        </div>
    </div>
</div>
{{-- ============================= --}}
{{-- EXTRA INFO SECTION (NEW UI) --}}
{{-- ============================= --}}
<div class="row mt-5 g-4">

    {{-- How OnlyCats Works --}}
    <div class="col-md-6">
        <div class="card p-4 h-100 shadow-sm">
            <h5 class="fw-bold mb-3">
                ℹ️ How OnlyCats Works
            </h5>

            <ul class="text-muted mb-0">
                <li>Submit rescue reports for cats in need</li>
                <li>Clinic team treats rescued cats</li>
                <li>Admin reviews and approves adoption</li>
                <li>You can track everything from this dashboard</li>
            </ul>
        </div>
    </div>

    {{-- My Account --}}
    <div class="col-md-6">
        <div class="card p-4 h-100 shadow-sm">
            <h5 class="fw-bold mb-3">
                👤 My Account
            </h5>

            <p class="mb-1">
                <strong>Name:</strong> {{ auth()->user()->name }}
            </p>
            <p class="mb-1">
                <strong>Email:</strong> {{ auth()->user()->email }}
            </p>
            <p class="text-muted mb-0">
                Role: User (Volunteer / Adopter)
            </p>
        </div>
    </div>

</div>

@endsection

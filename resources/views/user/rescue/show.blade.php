@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Rescue Detail</h2>
    <p class="text-muted">Detail laporan rescue yang kamu buat.</p>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <h5 class="fw-semibold mb-3">🐱 Cat Information</h5>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Name</div>
            <div class="col-md-8">{{ $rescue->cat->name ?? '-' }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Gender</div>
            <div class="col-md-8">{{ ucfirst($rescue->cat->gender ?? '-') }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Age</div>
            <div class="col-md-8">
                {{ $rescue->cat->age ? $rescue->cat->age . ' years' : '-' }}
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 text-muted">Breed</div>
            <div class="col-md-8">{{ $rescue->cat->breed ?? '-' }}</div>
        </div>

        <hr>

        <h5 class="fw-semibold mb-3">📍 Rescue Information</h5>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Location</div>
            <div class="col-md-8">{{ $rescue->location }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Report Date</div>
            <div class="col-md-8">{{ $rescue->report_date }}</div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 text-muted">Status</div>
            <div class="col-md-8">
                <span class="badge bg-secondary">
                    {{ ucfirst($rescue->status) }}
                </span>
            </div>
        </div>

        <hr>

        <h5 class="fw-semibold mb-3">📝 Condition / Notes</h5>

        <div class="p-3 bg-light rounded">
            {{ $rescue->condition ?? '-' }}
        </div>

    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('user.rescue.index') }}" class="btn btn-outline-secondary">
        ← Back
    </a>
</div>
@endsection

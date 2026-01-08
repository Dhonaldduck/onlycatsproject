@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Add Medical Record</h2>
    <p class="text-muted mb-0">
        Buat rekam medis untuk kucing: <span class="fw-semibold">{{ $cat->name }}</span>
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card p-4">
    <div class="mb-3">
        <div class="fw-semibold">Cat Info</div>
        <div class="text-muted small">
            Breed: {{ $cat->breed ?? '-' }} • Age: {{ $cat->age ?? '-' }} years • Status: {{ $cat->status ?? '-' }}
        </div>
    </div>

    <form method="POST" action="{{ route('clinic.medical.store', $cat->id) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Diagnosis <span class="text-danger">*</span></label>
            <input
                type="text"
                name="diagnosis"
                class="form-control"
                value="{{ old('diagnosis') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Treatment</label>
            <input
                type="text"
                name="treatment"
                class="form-control"
                value="{{ old('treatment') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Health Status <span class="text-danger">*</span></label>
            <select name="health_status" class="form-select" required>
    <option value="" disabled {{ old('health_status') ? '' : 'selected' }}>Pilih status</option>

    <option value="under_treatment" {{ old('health_status') === 'under_treatment' ? 'selected' : '' }}>
        Under Treatment
    </option>

    <option value="recovering" {{ old('health_status') === 'recovering' ? 'selected' : '' }}>
        Recovering
    </option>

    <option value="ready_for_adoption" {{ old('health_status') === 'ready_for_adoption' ? 'selected' : '' }}>
        Ready for Adoption
    </option>
</select>

            <div class="form-text">Kalau pilih <b>Healthy</b>, status kucing akan jadi <b>ready</b> (siap diadopsi).</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-orange">Save Record</button>
            <a href="{{ route('clinic.dashboard') }}" class="btn btn-outline-orange">Cancel</a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Report Rescue</h2>
    <p class="text-muted mb-0">Laporkan kucing terlantar / butuh pertolongan.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card p-4">
    <form method="POST" action="{{ route('user.rescue.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Cat Name (optional)</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g., Oyen">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">-- Choose --</option>
                    <option value="male" {{ old('gender')=='male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender')=='female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Age (optional)</label>
                <input type="number" name="age" class="form-control" value="{{ old('age') }}" min="0" placeholder="e.g., 2">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Breed (optional)</label>
                <input type="text" name="breed" class="form-control" value="{{ old('breed') }}" placeholder="e.g., Domestic">
            </div>

            <div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Rescue Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Report Date</label>
        <input type="date"
               name="report_date"
               class="form-control"
               value="{{ old('report_date', now()->toDateString()) }}"
               required>
    </div>
</div>


            <div class="col-12 mb-3">
                <label class="form-label">Condition / Notes (optional)</label>
                <textarea name="condition" class="form-control" rows="3" required>{{ old('condition') }}</textarea>

            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Photo (optional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                <div class="text-muted small mt-1">JPG/PNG/WEBP, max 4MB.</div>
            </div>

        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-orange">Submit Report</button>
            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-orange">Cancel</a>
        </div>
    </form>
</div>
@endsection

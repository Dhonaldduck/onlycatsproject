@extends('layouts.app') {{-- sesuaikan dengan layout admin kamu --}}
@section('content')

<div class="container py-4">

  {{-- Header --}}
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h3 class="mb-1">Rescue Request Detail</h3>
      <div class="text-muted">
        Report #{{ $report->id }} • Status:
        <span class="badge
          @if($report->status === 'pending') bg-warning text-dark
          @elseif($report->status === 'approved') bg-success
          @else bg-danger
          @endif
        ">
          {{ strtoupper($report->status) }}
        </span>
      </div>
    </div>

    <a href="{{ route('admin.rescues.index') }}" class="btn btn-outline-secondary">
      ← Back
    </a>
  </div>

  {{-- Alerts --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="row g-4">

    {{-- LEFT : PHOTO + ACTION --}}
    <div class="col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-body">

          <h5 class="card-title mb-3">Cat Photo</h5>

          {{-- FOTO (BEST PRACTICE + AMAN) --}}
          @if ($report->cat && $report->cat->photo_path)
            <img
              src="{{ asset('storage/' . $report->cat->photo_path) }}"
              alt="Cat Photo"
              class="img-fluid rounded w-100"
              style="max-height: 420px; object-fit: cover;"
            >
          @else
            <div class="border rounded d-flex align-items-center justify-content-center"
                 style="height: 280px; background: #fafafa;">
              <span class="text-muted">No photo available</span>
            </div>
          @endif

          {{-- ADMIN ACTION --}}
          @if($report->status === 'pending')
            <div class="mt-4">
              <h6 class="mb-2">Admin Action</h6>

              <div class="d-flex gap-2">
                <form method="POST" action="{{ route('admin.rescues.approve', $report->id) }}">
                  @csrf
                  @method('PATCH')
                  <button class="btn btn-success">Approve</button>
                </form>

                <button class="btn btn-danger" type="button"
                        data-bs-toggle="collapse" data-bs-target="#rejectBox">
                  Reject
                </button>
              </div>

              <div class="collapse mt-3" id="rejectBox">
                <form method="POST" action="{{ route('admin.rescues.reject', $report->id) }}">
                  @csrf
                  @method('PATCH')

                  <label class="form-label mt-2">Reject Reason (optional)</label>
                  <textarea name="admin_note" class="form-control" rows="3"></textarea>

                  <button class="btn btn-danger mt-3">Confirm Reject</button>
                </form>
              </div>
            </div>
          @elseif($report->admin_note)
            <div class="alert alert-secondary mt-4">
              <strong>Admin Note:</strong><br>
              {{ $report->admin_note }}
            </div>
          @endif

        </div>
      </div>
    </div>

    {{-- RIGHT : DETAIL --}}
    <div class="col-lg-7">

      {{-- CAT INFORMATION --}}
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
          <h5 class="card-title mb-3">Cat Information</h5>

          <div class="row g-3">
            <div class="col-md-6">
              <small class="text-muted">Name</small>
              <div class="fw-semibold">{{ $report->cat?->name ?? '-' }}</div>
            </div>

            <div class="col-md-6">
              <small class="text-muted">Breed</small>
              <div class="fw-semibold">{{ $report->cat?->breed ?? '-' }}</div>
            </div>

            <div class="col-md-6">
              <small class="text-muted">Gender</small>
              <div class="fw-semibold text-capitalize">{{ $report->cat?->gender ?? '-' }}</div>
            </div>

            <div class="col-md-6">
              <small class="text-muted">Age</small>
              <div class="fw-semibold">
                {{ $report->cat?->age !== null ? $report->cat->age . ' month(s)' : '-' }}
              </div>
            </div>

            <div class="col-md-6">
              <small class="text-muted">Cat Status</small>
              <div class="fw-semibold text-capitalize">{{ $report->cat?->status ?? '-' }}</div>
            </div>

            <div class="col-12">
              <small class="text-muted">Description</small>
              <div class="fw-semibold">{{ $report->cat?->description ?? '-' }}</div>
            </div>
          </div>
        </div>
      </div>

      {{-- RESCUE REPORT --}}
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
          <h5 class="card-title mb-3">Rescue Report</h5>

          <div class="row g-3">
            <div class="col-md-6">
              <small class="text-muted">Location</small>
              <div class="fw-semibold">{{ $report->location }}</div>
            </div>

            <div class="col-md-6">
              <small class="text-muted">Report Date</small>
              <div class="fw-semibold">
                {{ \Carbon\Carbon::parse($report->report_date)->format('d M Y') }}
              </div>
            </div>

            <div class="col-12">
              <small class="text-muted">Condition / Notes</small>
              <div class="fw-semibold">{{ $report->condition }}</div>
            </div>
          </div>
        </div>
      </div>

      {{-- VOLUNTEER --}}
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title mb-3">Volunteer Information</h5>

          <div class="row g-3">
            <div class="col-md-6">
              <small class="text-muted">Name</small>
              <div class="fw-semibold">{{ $report->volunteer?->name ?? '-' }}</div>
            </div>

            <div class="col-md-6">
              <small class="text-muted">Email</small>
              <div class="fw-semibold">{{ $report->volunteer?->email ?? '-' }}</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection

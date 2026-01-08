@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-start">
    <div>
        <h2 class="fw-bold mb-0">Medical Records</h2>
        <p class="text-muted mb-0">
            Detail rekam medis untuk kucing: <span class="fw-semibold">{{ $cat->name }}</span>
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('clinic.medical.create', $cat->id) }}" class="btn btn-orange">
            + Add Record
        </a>
        <a href="{{ route('clinic.dashboard') }}" class="btn btn-outline-orange">
            Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- Cat detail + photo --}}
@php
  // menghasilkan URL seperti: http://127.0.0.1:8000/storage/cats/xxx.jpg
  $photoUrl = $cat->photo_path ? url('/storage/' . ltrim($cat->photo_path, '/')) : null;

  $cs = $cat->status ?? '-';
  $catBadge = match($cs) {
    'ready' => 'success',
    'treated' => 'warning text-dark',
    'adopted' => 'dark',
    default => 'secondary', // rescued / lainnya
  };
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
  <div class="card-body">
    <div class="row g-4 align-items-start">
      {{-- Photo --}}
      <div class="col-md-4">
        <div class="rounded overflow-hidden" style="background:#fafafa; border:1px solid #eee;">
          @if($photoUrl)
            <img
              src="{{ $photoUrl }}?v={{ time() }}"
              alt="Cat Photo"
              class="w-100"
              style="height: 260px; object-fit: cover;"
            >
          @else
            <div class="d-flex align-items-center justify-content-center" style="height: 260px;">
              <span class="text-muted">No photo</span>
            </div>
          @endif
        </div>

        @if($photoUrl)
          <a href="{{ $photoUrl }}" target="_blank" class="small text-muted d-inline-block mt-2">
            Open photo
          </a>
        @endif
      </div>

      {{-- Details --}}
      <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h5 class="mb-1">Cat Information</h5>
            <div class="text-muted small">Data profil kucing untuk proses perawatan.</div>
          </div>

          <span class="badge bg-{{ $catBadge }}" style="height: fit-content;">
            {{ strtoupper($cs) }}
          </span>
        </div>

        <div class="row g-3 mt-2">
          <div class="col-sm-6">
            <div class="text-muted small">Name</div>
            <div class="fw-semibold">{{ $cat->name ?? '-' }}</div>
          </div>

          <div class="col-sm-6">
            <div class="text-muted small">Breed</div>
            <div class="fw-semibold">{{ $cat->breed ?? '-' }}</div>
          </div>

          <div class="col-sm-6">
            <div class="text-muted small">Gender</div>
            <div class="fw-semibold text-capitalize">{{ $cat->gender ?? '-' }}</div>
          </div>

          <div class="col-sm-6">
            <div class="text-muted small">Age</div>
            <div class="fw-semibold">
              {{ $cat->age !== null ? $cat->age . ' years' : '-' }}
            </div>
          </div>

          <div class="col-12">
            <div class="text-muted small">Description</div>
            <div class="fw-semibold">{{ $cat->description ?? '-' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- History --}}
<div class="card p-3 shadow-sm border-0" style="border-radius: 16px;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-semibold">History</div>
        <div class="text-muted small">Total: {{ $cat->medicalRecords->count() }}</div>
    </div>

    @if($cat->medicalRecords->count() === 0)
        <p class="text-muted mb-0">Belum ada rekam medis.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Diagnosis</th>
                        <th>Treatment</th>
                        <th>Health Status</th>
                        <th>Clinic</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($cat->medicalRecords as $i => $record)
                    @php
                        $hs = $record->health_status;
                        $badge = match($hs) {
                            'ready_for_adoption' => 'success',
                            'recovering' => 'warning text-dark',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-muted">{{ $record->created_at?->format('d M Y, H:i') }}</td>
                        <td class="fw-semibold">{{ $record->diagnosis }}</td>
                        <td class="text-muted">{{ $record->treatment ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $badge }}">
                                {{ str_replace('_',' ', $hs) }}
                            </span>
                        </td>
                        <td class="text-muted">
                            {{ $record->clinicUser?->name ?? '-' }}
                        </td>
                    </tr>

                    @if($record->notes)
                        <tr>
                            <td></td>
                            <td colspan="5" class="text-muted">
                                <span class="fw-semibold text-dark">Notes:</span> {{ $record->notes }}
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

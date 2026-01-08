@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">My Rescues</h2>
        <p class="text-muted mb-0">Daftar laporan rescue yang pernah kamu buat.</p>
    </div>

    <a href="{{ route('user.rescue.create') }}" class="btn btn-orange">
        + Report Rescue
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card p-3">
    @if($rescues->count() === 0)
        <p class="text-muted mb-0">Belum ada laporan rescue.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cat</th>
                        <th>Location</th>
                        <th>Report Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($rescues as $i => $rescue)
                    @php
                        $status = $rescue->status ?? 'pending';
                        $badgeClass = match($status) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            default => 'secondary',
                        };
                    @endphp

                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">
                                {{ $rescue->cat->name ?? '-' }}
                            </div>
                            <div class="text-muted small">
                                Breed: {{ $rescue->cat->breed ?? '-' }}
                            </div>
                        </td>
                        <td>{{ $rescue->location ?? '-' }}</td>
                        <td>{{ $rescue->report_date ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $badgeClass }}">
                                {{ $status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('user.rescue.show', $rescue->id) }}"
                               class="btn btn-outline-orange btn-sm">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

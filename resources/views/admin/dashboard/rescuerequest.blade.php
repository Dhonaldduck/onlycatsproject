@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Rescue Requests</h2>
    <p class="text-muted">Semua laporan rescue dari user. Admin bisa approve / reject.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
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
            @forelse($reports as $i => $r)
                @php
                    $badgeClass = match($r->status) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'secondary',
                    };
                @endphp

                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $r->cat?->name ?? '-' }}</div>
                        <div class="text-muted small">Volunteer: {{ $r->volunteer?->name ?? '-' }}</div>
                    </td>
                    <td>{{ $r->location }}</td>
                    <td>{{ $r->report_date }}</td>
                    <td>
                        <span class="badge bg-{{ $badgeClass }}">
                            {{ $r->status }}
                        </span>
                    </td>

                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            {{-- Kalau masih pending: tombol aktif --}}
                            <a href="{{ route('admin.rescues.show', $r->id) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                            @if($r->status === 'pending')
                                <form method="POST" action="{{ route('admin.rescues.approve', $r->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.rescues.reject', $r->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Reject
                                    </button>
                                </form>

                            {{-- Kalau sudah diproses: tombol disabled --}}
                            @else
                                <button
                                    type="button"
                                    class="btn btn-sm btn-success"
                                    disabled
                                    style="{{ $r->status === 'approved' ? 'opacity:1' : 'opacity:.35' }}"
                                >
                                    Approve
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    disabled
                                    style="{{ $r->status === 'rejected' ? 'opacity:1' : 'opacity:.35' }}"
                                >
                                    Reject
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada laporan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Adoption Requests</h2>
    <p class="text-muted">Semua pengajuan adopsi dari user. Admin bisa approve / reject.</p>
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
                    <th>Adopter</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($adoptions as $i => $a)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $a->cat?->name ?? '-' }}</div>
                        <div class="text-muted small">Breed: {{ $a->cat?->breed ?? '-' }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $a->adopter?->name ?? '-' }}</div>
                        <div class="text-muted small">{{ $a->adopter?->email ?? '-' }}</div>
                    </td>
                    <td>{{ $a->created_at?->format('Y-m-d') }}</td>
                    <td>
                        <span class="badge bg-{{ $a->status === 'approved' ? 'success' : ($a->status === 'rejected' ? 'danger' : 'secondary') }}">
                            {{ $a->status }}
                        </span>
                    </td>
                    <td class="text-end">
                        @if($a->status === 'pending')
                            <div class="d-flex justify-content-end gap-2">
                                <form method="POST" action="{{ route('admin.adoptions.approve', $a->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success" type="submit">Approve</button>
                                </form>

                                <form method="POST" action="{{ route('admin.adoptions.reject', $a->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-danger" type="submit">Reject</button>
                                </form>
                            </div>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada pengajuan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

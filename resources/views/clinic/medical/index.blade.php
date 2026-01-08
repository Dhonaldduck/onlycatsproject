@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Clinic Dashboard</h2>
        <p class="text-muted mb-0">Daftar kucing yang siap diperiksa / dibuat rekam medis.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-3">
    @if($cats->isEmpty())
        <div class="text-center text-muted p-4">
            Belum ada kucing dengan status <b>rescued</b> atau <b>treated</b>.
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cat</th>
                        <th>Status</th>
                        <th>Rescue Report</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cats as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $cat->name ?? 'Unknown Cat' }}</div>
                                <div class="text-muted small">Breed: {{ $cat->breed ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $cat->status }}</span>
                            </td>
                            <td class="text-muted">
                                {{ optional($cat->rescueReport)->location ?? '-' }}
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-orange"
                                   href="{{ route('clinic.medical.create', $cat->id) }}">
                                    Add Record
                                </a>

                                <a class="btn btn-sm btn-outline-orange"
                                   href="{{ route('clinic.medical.show', $cat->id) }}">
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

@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-start">
    <div>
        <h2 class="fw-bold mb-0">Ready for Adoption</h2>
        <p class="text-muted mb-0">Daftar kucing yang siap untuk diadopsi.</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-orange">
        Back
    </a>
</div>

<div class="card p-3">
    @if($cats->count() === 0)
        <p class="text-muted mb-0">Belum ada kucing yang ready untuk diadopsi.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cat</th>
                        <th>Status</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($cats as $i => $cat)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $cat->name }}</div>
                            <div class="text-muted small">Breed: {{ $cat->breed ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-success">ready</span>
                        </td>
                        <td class="text-muted">
                            {{ $cat->updated_at?->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

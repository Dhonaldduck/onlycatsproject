@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">
    My <span style="color:#D77A2B">Adoption</span>
</h2>

@if($adoptions->isEmpty())
    <div class="card p-4 text-center">
        <p class="text-muted mb-3">Kamu belum mengajukan adopsi.</p>
        <a href="{{ route('user.adoption.index') }}" class="btn btn-orange">
            Cari Kucing untuk Diadopsi
        </a>
    </div>
@else
    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Cat</th>
                        <th>Status</th>
                        <th>Admin Note</th>
                        <th>Requested At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($adoptions as $adoption)
                        <tr>
                            <td class="fw-semibold">
                                {{ $adoption->cat?->name ?? '-' }}
                                <div class="text-muted small">
                                    Age: {{ $adoption->cat?->age ?? '-' }} years
                                </div>
                            </td>

                            <td>
                                @php
                                    $status = $adoption->status;
                                    $badge = match($status) {
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp

                                <span class="badge {{ $badge }} px-3 py-2 text-uppercase">
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="text-muted">
                                {{ $adoption->admin_note ?? '-' }}
                            </td>

                            <td class="text-muted">
                                {{ $adoption->created_at?->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

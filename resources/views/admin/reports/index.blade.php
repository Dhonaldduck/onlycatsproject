@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">System <span class="text-orange">Reports</span></h2>
        <p class="text-muted mb-0">Laporan kucing masuk (Rescue Approved) & keluar (Adoption Approved).</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        ← Back to Dashboard
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="fw-semibold">🐱 Cats Rescued (Approved)</div>
                    <div class="fs-2 fw-bold">{{ $rescueApprovedCount }}</div>
                    <div class="text-muted small">Share: <span class="badge bg-warning">{{ $rescueShare }}%</span></div>
                </div>
                <span class="badge bg-light text-dark align-self-start">IN</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="fw-semibold">🏠 Cats Adopted (Approved)</div>
                    <div class="fs-2 fw-bold">{{ $adoptionApprovedCount }}</div>
                    <div class="text-muted small">Share: <span class="badge bg-warning">{{ $adoptionShare }}%</span></div>
                </div>
                <span class="badge bg-light text-dark align-self-start">OUT</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="fw-semibold">📦 Total Movement</div>
                    <div class="fs-2 fw-bold">{{ $totalMovement }}</div>
                    <div class="text-muted small">Approved only</div>
                </div>
                <span class="badge bg-light text-dark align-self-start">SUM</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <div class="fw-bold mb-2">📌 Approved Ratio</div>
            <div class="text-muted small mb-3">
                Pie chart perbandingan jumlah rescue approved dan adoption approved.
            </div>

            <div style="max-width: 420px; margin: 0 auto;">
                <canvas id="approvedPie"></canvas>
            </div>

            <div class="text-muted small mt-3">
                *Jika chart tidak muncul, pastikan Chart.js berhasil load dari CDN.
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-bold">🧡 Rescue Approved</div>
                <span class="badge bg-warning text-dark">{{ $rescueApprovedCount }} cats</span>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cat Name</th>
                            <th class="text-end">Current Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($rescueApproved as $i => $r)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $r->cat?->name ?? '-' }}</td>
                            <td class="text-end">
                                <span class="badge bg-success">{{ $r->cat?->status ?? '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted text-center">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-bold">💙 Adoption Approved</div>
                <span class="badge bg-warning text-dark">{{ $adoptionApprovedCount }} cats</span>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cat Name</th>
                            <th class="text-end">Current Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($adoptionApproved as $i => $a)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $a->cat?->name ?? '-' }}</td>
                            <td class="text-end">
                                <span class="badge bg-secondary">{{ $a->cat?->status ?? '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted text-center">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('approvedPie');

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Rescue Approved', 'Adoption Approved'],
            datasets: [{
                data: [{{ $rescueApprovedCount }}, {{ $adoptionApprovedCount }}],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
@endsection

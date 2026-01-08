@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Admin Dashboard</h2>
    <p class="text-muted">Ringkasan data OnlyCats.</p>
</div>

<div class="row g-3">
    <div class="col-md-4">
    <a href="{{ route('admin.reports.index') }}" class="text-decoration-none text-dark">
        <div class="card p-4 h-100 stat-card">
            <h6 class="text-muted mb-2">System Reports</h6>
            <h2 class="fw-bold">{{ $totalCats ?? 0 }}</h2>
        </div>
    </a>
</div>


    <div class="col-md-4">
    <a href="{{ route('admin.cats.ready') }}" class="text-decoration-none text-dark">
        <div class="card p-4 h-100 stat-card">
            <h6 class="text-muted mb-2">Ready for Adoption</h6>
            <h2 class="fw-bold text-success">{{ $readyForAdoption ?? 0 }}</h2>
        </div>
    </a>
</div>

<style>
  .stat-card{
    cursor: pointer;
    transition: background-color .15s ease, transform .15s ease, box-shadow .15s ease;
  }

  /* saat diarahkan mouse -> jadi sedikit abu */
  .stat-card:hover{
    background-color: #f2f2f2;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
  }

  /* saat benar-benar diklik (mousedown) -> efek pressed */
  .stat-card:active{
    background-color: #e9e9e9;
    transform: translateY(0px);
    box-shadow: 0 3px 10px rgba(0,0,0,.06);
  }
</style>



    <div class="col-md-4">
    <a href="{{ route('admin.rescues.index') }}" class="text-decoration-none text-dark">
        <div class="card p-4 h-100 stat-card">
            <h6 class="text-muted mb-2">Rescue Review</h6>
            <h2 class="fw-bold">{{ $rescuedCats ?? 0 }}</h2>
        </div>
    </a>
</div>

<style>
  .stat-card{
    cursor: pointer;
    transition: background-color .15s ease,
                transform .15s ease,
                box-shadow .15s ease;
  }

  .stat-card:hover{
    background-color: #f2f2f2;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
  }

  .stat-card:active{
    background-color: #e9e9e9;
    transform: translateY(0);
    box-shadow: 0 3px 10px rgba(0,0,0,.06);
  }
</style>



    <div class="col-md-6">
    <a href="{{ route('admin.adoptions.index', ['status' => 'approved']) }}"
       class="text-decoration-none text-dark">

        <div class="card p-4 h-100 stat-card">
            <h6 class="text-muted mb-2">Approved Adoptions</h6>
            <h2 class="fw-bold text-primary">{{ $approvedAdoptions ?? 0 }}</h2>
        </div>

    </a>
</div>


    <div class="col-md-6">
    <a href="{{ route('admin.adoptions.index') }}"
       class="text-decoration-none text-dark">

        <div class="card p-4 h-100 stat-card">
            <h6 class="text-muted mb-2">Pending Adoptions</h6>
            <h2 class="fw-bold text-warning">
                {{ $pendingAdoptions ?? 0 }}
            </h2>
        </div>

    </a>
</div>



</div>
    
</div>
@endsection

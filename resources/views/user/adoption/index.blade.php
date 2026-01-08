@extends('layouts.app')

@section('content')
<h2 class="fw-bold text-center mb-4">Meet Our <span style="color:#D77A2B">Cats</span></h2>

<div class="row">
@foreach($cats as $cat)
<div class="col-md-3 mb-4">
    <div class="card h-100">
        <img src="https://placekitten.com/400/300" class="card-img-top">

        <div class="card-body text-center">
            <h5 class="fw-bold">{{ $cat->name }}</h5>
            <p class="text-muted">{{ $cat->age }} years</p>

           <form method="POST" action="{{ route('user.adoption.store', $cat->id) }}">
    @csrf
    <button type="submit" class="btn btn-orange btn-sm">
        Adopt {{ $cat->name }}
    </button>
</form>


        </div>
    </div>
</div>
@endforeach
</div>
@endsection

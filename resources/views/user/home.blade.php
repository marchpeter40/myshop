@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12 mb-4">
    <div class="p-4 bg-white rounded shadow-sm">
      <h1>Welcome to {{ config('app.name') }}</h1>
      <p class="lead">Browse our products and shop easily.</p>
    </div>
  </div>

  @foreach($featured->chunk(4) as $chunk)
    <div class="row mb-3">
      @foreach($chunk as $p)
        <div class="col-6 col-md-3">
          <div class="card mb-3">
            @if($p->image)
              <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" style="height:160px; object-fit:cover" />
            @endif
            <div class="card-body">
              <h6 class="card-title">{{ $p->name }}</h6>
              <p class="card-text small">{{ Str::limit($p->description,50) }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="text-primary fw-bold">₱{{ number_format($p->price,2) }}</div>
                <a href="{{ route('products.show',$p) }}" class="btn btn-sm btn-outline-primary">View</a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endforeach
</div>
@endsection

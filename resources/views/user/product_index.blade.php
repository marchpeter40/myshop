@extends('layouts.app')

@section('content')
<h4>Products</h4>

<div class="row">
  @foreach($products as $product)
    <div class="col-6 col-md-3 mb-3">
      <div class="card h-100">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}" style="height:160px; object-fit:cover" class="card-img-top">
        @endif
        <div class="card-body d-flex flex-column">
          <h6>{{ $product->name }}</h6>
          <p class="small">{{ Str::limit($product->description,80) }}</p>
          <div class="mt-auto d-flex justify-content-between align-items-center">
            <div class="fw-bold">₱{{ number_format($product->price,2) }}</div>
            <a href="{{ route('products.show',$product) }}" class="btn btn-sm btn-outline-primary">Details</a>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>

{{ $products->links() }}
@endsection

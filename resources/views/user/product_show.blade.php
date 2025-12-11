@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-6">
    @if($product->image)
      <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded" />
    @endif
  </div>
  <div class="col-md-6">
    <h3>{{ $product->name }}</h3>
    <p class="text-muted">{{ number_format($product->price,2) }}</p>
    <p>{{ $product->description }}</p>

    <form method="POST" action="{{ route('cart.add', $product) }}">
      @csrf
      <div class="mb-3 w-50">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" value="1" min="1" class="form-control">
      </div>
      <button class="btn btn-primary">Add to Cart</button>
    </form>
  </div>
</div>
@endsection

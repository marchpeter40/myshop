@extends('layouts.app')

@section('content')
<h4>Your Cart</h4>

@if($items->isEmpty())
  <div class="alert alert-info">Your cart is empty.</div>
@else
  <table class="table">
    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
      @foreach($items as $item)
        <tr>
          <td>{{ $item->product->name }}</td>
          <td>{{ number_format($item->price,2) }}</td>
          <td>
            <form method="POST" action="{{ route('cart.update',$item) }}">
              @csrf
              <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control" style="width:100px; display:inline-block">
              <button class="btn btn-sm btn-primary">Update</button>
            </form>
          </td>
          <td>{{ number_format($item->price * $item->quantity,2) }}</td>
          <td>
            <form method="POST" action="{{ route('cart.remove', $item) }}">@csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Remove</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center">
    <h5>Total: <strong>{{ number_format($total,2) }}</strong></h5>
    <a href="{{ route('checkout.view') }}" class="btn btn-success">Proceed to Checkout</a>
  </div>
@endif
@endsection

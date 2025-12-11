@extends('layouts.app')

@section('content')
<div class="p-3 card">
  <h4>Order Success</h4>
  @if($order)
    <p>Thank you! Your order #{{ $order->id }} was received. Status: {{ $order->status }}</p>
  @else
    <p>Order not found.</p>
  @endif
  <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
</div>
@endsection

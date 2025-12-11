@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h2 class="text-success">Payment Successful!</h2>
    <p>Your PayPal payment has been successfully processed.</p>
    <a href="{{ route('home') }}" class="mt-3 btn btn-primary">Return Home</a>
</div>
@endsection

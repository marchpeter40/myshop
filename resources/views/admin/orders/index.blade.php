@extends('layouts.app')

@section('content')
<h4>Orders</h4>

<table class="table">
  <thead><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
  <tbody>
    @foreach($orders as $o)
      <tr>
        <td>{{ $o->id }}</td>
        <td>{{ $o->user?->name }}</td>
        <td>{{ number_format($o->total,2) }}</td>
        <td>{{ $o->status }}</td>
        <td>{{ $o->created_at->format('Y-m-d H:i') }}</td>
        <td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $orders->links() }}
@endsection

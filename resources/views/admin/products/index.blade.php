@extends('layouts.app')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
  <h4>Products</h4>
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Create Product</a>
</div>

<table class="table">
  <thead><tr><th>#</th><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($products as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td style="width:80px">
          @if($p->image)
            <img src="{{ asset('storage/'.$p->image) }}" style="max-width:70px" />
          @endif
        </td>
        <td>{{ $p->name }}</td>
        <td>₱{{ number_format($p->price,2) }}</td>
        <td>{{ $p->stock }}</td>
        <td>
          <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
          <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete product?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $products->links() }}
@endsection

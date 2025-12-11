@extends('layouts.app')

@section('content')
<h4>Edit Product</h4>

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name',$product->name) }}">
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description',$product->description) }}</textarea>
  </div>
  <div class="mb-3 row">
    <div class="col">
      <label class="form-label">Price</label>
      <input name="price" class="form-control" value="{{ old('price',$product->price) }}">
    </div>
    <div class="col">
      <label class="form-label">Stock</label>
      <input name="stock" class="form-control" value="{{ old('stock',$product->stock) }}">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Current Image</label><br/>
    @if($product->image)
      <img src="{{ asset('storage/'.$product->image) }}" style="max-width:120px" class="mb-2"/>
    @endif
    <input name="image" type="file" class="form-control">
  </div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection

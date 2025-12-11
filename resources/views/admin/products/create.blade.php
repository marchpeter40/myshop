@extends('layouts.app')

@section('content')
<h4>Create Product</h4>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name') }}">
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
  </div>
  <div class="mb-3 row">
    <div class="col">
      <label class="form-label">Price</label>
      <input name="price" class="form-control" value="{{ old('price') }}">
    </div>
    <div class="col">
      <label class="form-label">Stock</label>
      <input name="stock" class="form-control" value="{{ old('stock',0) }}">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Image</label>
    <input name="image" type="file" class="form-control">
  </div>
  <button class="btn btn-primary">Create</button>
</form>
@endsection

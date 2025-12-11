@extends('layouts.app')

@section('content')
<h4>Create User</h4>

<form method="POST" action="{{ route('admin.users.store') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name') }}">
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" class="form-control" value="{{ old('email') }}">
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input name="password" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input name="password_confirmation" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role" class="form-select">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <button class="btn btn-primary">Create</button>
</form>
@endsection

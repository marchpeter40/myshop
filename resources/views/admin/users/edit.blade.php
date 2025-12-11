@extends('layouts.app')

@section('content')
<h4>Edit User</h4>

<form method="POST" action="{{ route('admin.users.update', $user) }}">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name',$user->name) }}">
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" class="form-control" value="{{ old('email',$user->email) }}">
  </div>
  <div class="mb-3">
    <label class="form-label">New Password (leave blank to keep)</label>
    <input name="password" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input name="password_confirmation" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role" class="form-select">
      <option value="user" @selected($user->role==='user')>User</option>
      <option value="admin" @selected($user->role==='admin')>Admin</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection

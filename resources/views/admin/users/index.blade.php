@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Users</h4>
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Create User</a>
</div>

<table class="table table-hover">
  <thead>
    <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr>
  </thead>
  <tbody>
    @foreach($users as $u)
      <tr>
        <td>{{ $u->id }}</td>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>{{ $u->role }}</td>
        <td>{{ $u->created_at->format('Y-m-d') }}</td>
        <td>
          <a href="{{ route('admin.users.edit',$u) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
          <form action="{{ route('admin.users.destroy',$u) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete user?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $users->links() }}
@endsection

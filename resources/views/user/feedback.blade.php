@extends('layouts.app')

@section('content')
<h4>Feedback</h4>

<form method="POST" action="{{ route('feedback.store') }}">
  @csrf
  @guest
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" class="form-control" value="{{ old('email') }}">
    </div>
  @endguest

  <div class="mb-3">
    <label class="form-label">Message</label>
    <textarea name="message" class="form-control">{{ old('message') }}</textarea>
  </div>

  <button class="btn btn-primary">Send Feedback</button>
</form>
@endsection

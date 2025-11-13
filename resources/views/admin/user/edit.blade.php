@extends('layouts.app')

@section('title','Edit User')

@section('content')
<h4>Edit User</h4>
<form action="{{ route('admin.users.update', $user) }}" method="POST">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Nama</label>
    <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
  </div>
  <div class="mb-3">
    <label>Password (kosongkan jika tidak ingin mengganti)</label>
    <input name="password" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label>Konfirmasi Password</label>
    <input name="password_confirmation" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-control">
      <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
      <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection

@extends('layouts.app')

@section('title','Tambah User')

@section('content')
<h4>Tambah User</h4>
<form action="{{ route('admin.users.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Nama</label>
    <input name="name" class="form-control" value="{{ old('name') }}" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input name="email" type="email" class="form-control" value="{{ old('email') }}" required>
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Konfirmasi Password</label>
    <input name="password_confirmation" type="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-control">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection

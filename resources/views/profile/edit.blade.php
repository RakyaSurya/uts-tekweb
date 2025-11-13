@extends('layouts.app')

@section('title','Edit Profil')

@section('content')
<h4>Edit Profil</h4>

<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Nama</label>
    <input name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Avatar</label>
    <input type="file" name="avatar" class="form-control">
    @if($user->avatar)
      <img src="{{ asset('storage/'.$user->avatar) }}" style="max-width:120px" class="mt-2">
    @endif
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>

<hr>

<h5>Ganti Password</h5>
<form action="{{ route('profile.password') }}" method="POST">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Password Saat Ini</label>
    <input name="current_password" type="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Password Baru</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Konfirmasi Password</label>
    <input name="password_confirmation" type="password" class="form-control" required>
  </div>
  <button class="btn btn-warning">Ganti Password</button>
</form>
@endsection

@extends('layouts.app')

@section('title','Manajemen User')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h4>Manajemen User</h4>
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah User</a>
</div>

<table class="table table-bordered">
  <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($users as $u)
      <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>{{ $u->role }}</td>
        <td>
          <a class="btn btn-sm btn-warning" href="{{ route('admin.users.edit',$u) }}">Edit</a>
          <form class="d-inline" action="{{ route('admin.users.destroy',$u) }}" method="POST">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus user?')">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $users->links() }}
@endsection

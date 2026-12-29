@extends('layouts.app')
@section('content')
<h1>Master Operator</h1>
<h2>Tambah</h2>
<form method="POST" action="{{ route('admin.operators.store') }}">@csrf
<label>Nama <input name="name" required></label><label>NIP <input name="nip"></label><label>Kontak <input name="contact"></label>
<label>Status <select name="is_active"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></label>
<label>Email Login <input type="email" name="account_email"></label><label>Password Login <input type="password" name="account_password"></label><button>Tambah</button></form>
<table border="1" cellpadding="5"><tr><th>Nama</th><th>NIP</th><th>Kontak</th><th>Status</th><th>Email Login</th><th>Password Baru</th><th>Edit</th><th>Hapus</th></tr>
@foreach($operators as $operator)<tr>
<form method="POST" action="{{ route('admin.operators.update', $operator) }}">@csrf @method('PUT')
<td><input name="name" value="{{ $operator->name }}"></td><td><input name="nip" value="{{ $operator->nip }}"></td><td><input name="contact" value="{{ $operator->contact }}"></td>
<td><select name="is_active"><option value="1" @selected($operator->is_active)>Aktif</option><option value="0" @selected(! $operator->is_active)>Nonaktif</option></select></td>
<td><input type="email" name="account_email" value="{{ $operator->user?->email }}"></td><td><input type="password" name="account_password"></td><td><button>Update</button></td></form>
<td><form method="POST" action="{{ route('admin.operators.destroy', $operator) }}">@csrf @method('DELETE')<button>Hapus</button></form></td>
</tr>@endforeach</table>{{ $operators->links() }}
@endsection

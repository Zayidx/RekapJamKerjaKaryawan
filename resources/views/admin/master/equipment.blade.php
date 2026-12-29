@extends('layouts.app')
@section('content')
<h1>Master Alat</h1>
<h2>Tambah</h2>
<form method="POST" action="{{ route('admin.equipment.store') }}">@csrf
<label>Kode <input name="code" required></label><label>Nama <input name="name" required></label>
<label>Status <select name="is_active"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></label>
<label>Catatan <input name="notes"></label><button>Tambah</button></form>
<table border="1" cellpadding="5"><tr><th>Kode</th><th>Nama</th><th>Status</th><th>Catatan</th><th>Edit</th><th>Hapus</th></tr>
@foreach($equipment as $item)<tr>
<form method="POST" action="{{ route('admin.equipment.update', $item) }}">@csrf @method('PUT')
<td><input name="code" value="{{ $item->code }}"></td><td><input name="name" value="{{ $item->name }}"></td>
<td><select name="is_active"><option value="1" @selected($item->is_active)>Aktif</option><option value="0" @selected(! $item->is_active)>Nonaktif</option></select></td>
<td><input name="notes" value="{{ $item->notes }}"></td><td><button>Update</button></td></form>
<td><form method="POST" action="{{ route('admin.equipment.destroy', $item) }}">@csrf @method('DELETE')<button>Hapus</button></form></td>
</tr>@endforeach</table>{{ $equipment->links() }}
@endsection

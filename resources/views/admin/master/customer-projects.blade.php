@extends('layouts.app')
@section('content')
<h1>Master Customer / Project</h1>
<h2>Tambah</h2>
<form method="POST" action="{{ route('admin.customer-projects.store') }}">
    @csrf
    <label>Customer <input name="customer_name" required></label>
    <label>Project <input name="project_name" required></label>
    <label>Status <select name="is_active"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></label>
    <label>Catatan <input name="notes"></label>
    <button>Tambah</button>
</form>
<table border="1" cellpadding="5">
    <tr><th>Customer</th><th>Project</th><th>Status</th><th>Catatan</th><th>Edit</th><th>Hapus</th></tr>
    @foreach($customerProjects as $item)
        <tr>
            <form method="POST" action="{{ route('admin.customer-projects.update', $item) }}">
                @csrf @method('PUT')
                <td><input name="customer_name" value="{{ $item->customer_name }}" required></td>
                <td><input name="project_name" value="{{ $item->project_name }}" required></td>
                <td><select name="is_active"><option value="1" @selected($item->is_active)>Aktif</option><option value="0" @selected(! $item->is_active)>Nonaktif</option></select></td>
                <td><input name="notes" value="{{ $item->notes }}"></td>
                <td><button>Update</button></td>
            </form>
            <td>
                <form method="POST" action="{{ route('admin.customer-projects.destroy', $item) }}">
                    @csrf @method('DELETE')<button>Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
{{ $customerProjects->links() }}
@endsection

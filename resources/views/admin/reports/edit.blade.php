@extends('layouts.app')
@section('content')
<h1>Edit / Koreksi Laporan</h1>
<form method="POST" action="{{ route('admin.reports.update', $report) }}">
    @csrf @method('PUT')
    <label>Operator <select name="operator_id">@foreach($operators as $operator)<option value="{{ $operator->id }}" @selected($report->operator_id == $operator->id)>{{ $operator->name }}</option>@endforeach</select></label><br>
    <label>Alat <select name="equipment_id">@foreach($equipment as $item)<option value="{{ $item->id }}" @selected($report->equipment_id == $item->id)>{{ $item->name }}</option>@endforeach</select></label><br>
    <label>Customer / Project <select name="customer_project_id">@foreach($customerProjects as $item)<option value="{{ $item->id }}" @selected(old('customer_project_id', $report->customer_project_id) == $item->id)>{{ $item->label }}</option>@endforeach</select></label><br>
    <label>Tanggal <input type="date" name="work_date" value="{{ old('work_date', $report->work_date->format('Y-m-d')) }}" required></label><br>
    <label>Jam <input type="number" step="1" min="1" max="24" name="work_hours" value="{{ old('work_hours', \App\Support\HoursFormatter::format($report->work_hours)) }}" required></label><br>
    <button>Simpan & Audit</button>
</form>
<h2>Audit Log</h2>
<table border="1" cellpadding="5"><tr><th>Waktu</th><th>User</th><th>Field</th><th>Lama</th><th>Baru</th></tr>
@foreach($report->audits as $audit)<tr><td>{{ $audit->changed_at }}</td><td>{{ $audit->user->name }}</td><td>{{ $audit->field }}</td><td>{{ $audit->old_value }}</td><td>{{ $audit->new_value }}</td></tr>@endforeach
</table>
@endsection

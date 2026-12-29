@extends('layouts.app')
@section('content')
<h1>Dashboard Admin - Rekap Laporan</h1>
<p>Total jam: {{ \App\Support\HoursFormatter::format($summary['hours']) }} | Laporan: {{ $summary['reports'] }} | Alat aktif: {{ $summary['equipment'] }} | Operator aktif: {{ $summary['operators'] }}</p>
<form method="GET">
    <label>Dari <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"></label>
    <label>Sampai <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"></label>
    <label>Operator <select name="operator_id"><option value="">Semua</option>@foreach($operators as $operator)<option value="{{ $operator->id }}" @selected(($filters['operator_id'] ?? '') == $operator->id)>{{ $operator->name }}</option>@endforeach</select></label>
    <label>Alat <select name="equipment_id"><option value="">Semua</option>@foreach($equipment as $item)<option value="{{ $item->id }}" @selected(($filters['equipment_id'] ?? '') == $item->id)>{{ $item->name }}</option>@endforeach</select></label>
    <label>Customer/Project <select name="customer_project_id"><option value="">Semua</option>@foreach($customerProjects as $item)<option value="{{ $item->id }}" @selected(($filters['customer_project_id'] ?? '') == $item->id)>{{ $item->label }}</option>@endforeach</select></label>
    <label>Sort <select name="sort"><option value="work_date">Tanggal</option><option value="operator">Operator</option><option value="equipment">Alat</option><option value="customer_project">Customer/Project</option><option value="work_hours">Jam Kerja</option></select></label>
    <label>Urutan <select name="direction"><option value="desc">Turun</option><option value="asc">Naik</option></select></label>
    <button>Filter</button>
    <small>Kosongkan tanggal dari/sampai untuk semua periode.</small>
</form>
<p><a href="{{ route('admin.export', request()->query()) }}">Export Excel</a></p>
<div>
@foreach($operatorTabs as $index => $tab)
    <button type="button" onclick="showOperatorTab('operator-tab-{{ $tab['operator']->id }}')">{{ $tab['operator']->name }} ({{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam)</button>
@endforeach
</div>
@foreach($operatorTabs as $index => $tab)
<section id="operator-tab-{{ $tab['operator']->id }}" class="operator-tab" @if($index > 0) style="display:none" @endif>
    <h2>{{ $tab['operator']->name }} - Total {{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam</h2>
    <table border="1" cellpadding="5">
        <tr><th>Tanggal</th><th>Alat</th><th>Customer / Project</th><th>Jam</th><th>Aksi</th></tr>
        @foreach($tab['reports'] as $report)
            <tr>
                <td>{{ $report->work_date->format('d-m-Y') }}</td><td>{{ $report->equipment->name }}</td>
                <td>{{ $report->customerProject->label }}</td><td>{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td>
                <td><a href="{{ route('admin.reports.edit', $report) }}">Edit / Audit</a></td>
            </tr>
        @endforeach
    </table>
</section>
@endforeach
@if($operatorTabs->isEmpty())<p>Tidak ada laporan untuk filter ini.</p>@endif
<script>
function showOperatorTab(id) {
    document.querySelectorAll('.operator-tab').forEach(function(tab) { tab.style.display = 'none'; });
    document.getElementById(id).style.display = 'block';
}
</script>
@endsection

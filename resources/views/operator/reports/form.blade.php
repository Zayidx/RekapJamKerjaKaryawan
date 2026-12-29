@extends('layouts.app')
@section('content')
<h1>{{ $report ? 'Edit' : 'Input' }} Laporan</h1>
<form method="POST" action="{{ $report ? route('operator.reports.update', $report) : route('operator.reports.store') }}">
    @csrf
    @if($report) @method('PUT') @endif
    <input type="hidden" name="operator_id" value="{{ $operator->id }}">
    <label>Operator
        <select disabled><option>{{ $operator->name }}</option></select>
    </label><br>
    <label>Alat
        <select name="equipment_id" required>
            @foreach($equipment as $item)<option value="{{ $item->id }}" @selected(old('equipment_id', $report?->equipment_id) == $item->id)>{{ $item->code }} - {{ $item->name }}</option>@endforeach
        </select>
    </label><br>
    <label>Customer / Project
        <select name="customer_project_id" required>
            @foreach($customerProjects as $item)<option value="{{ $item->id }}" @selected(old('customer_project_id', $report?->customer_project_id) == $item->id)>{{ $item->label }}</option>@endforeach
        </select>
    </label><br>
    <label>Tanggal <input type="date" name="work_date" value="{{ old('work_date', $report?->work_date?->format('Y-m-d')) }}" required></label><br>
    <label>Jam Kerja <input type="number" step="1" min="1" max="24" name="work_hours" value="{{ old('work_hours', $report ? \App\Support\HoursFormatter::format($report->work_hours) : '') }}" required></label><br>
    <button type="submit">Simpan</button>
</form>
@endsection

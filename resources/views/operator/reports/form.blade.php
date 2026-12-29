@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-2xl p-4 md:p-6">
<div class="mb-6"><p class="text-xs uppercase tracking-widest text-amber-500">Operator</p><h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ $report ? 'Edit' : 'Input' }} Laporan</h1></div>
<form method="POST" action="{{ $report ? route('operator.reports.update', $report) : route('operator.reports.store') }}" class="rounded-lg border border-neutral-800 bg-neutral-900 p-4 md:p-6">
    @csrf
    @if($report) @method('PUT') @endif
    <input type="hidden" name="operator_id" value="{{ $operator->id }}">
    <div class="grid gap-4 sm:grid-cols-2">
    <label class="text-sm font-medium text-neutral-300">Tanggal hari kerja<input type="date" name="work_date" value="{{ old('work_date', $report?->work_date?->format('Y-m-d')) }}" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100 tabular-nums"></label>
    <label class="text-sm font-medium text-neutral-300">Jam kerja<input type="number" step="1" min="1" max="24" name="work_hours" value="{{ old('work_hours', $report ? \App\Support\HoursFormatter::format($report->work_hours) : '') }}" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100 tabular-nums"></label>
    </div>
    <label class="mt-4 block text-sm font-medium text-neutral-300">Alat<select name="equipment_id" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100">
            @foreach($equipment as $item)<option value="{{ $item->id }}" @selected(old('equipment_id', $report?->equipment_id) == $item->id)>{{ $item->code }} - {{ $item->name }}</option>@endforeach
        </select></label>
    <label class="mt-4 block text-sm font-medium text-neutral-300">Customer / Project<select name="customer_project_id" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100">
            @foreach($customerProjects as $item)<option value="{{ $item->id }}" @selected(old('customer_project_id', $report?->customer_project_id) == $item->id)>{{ $item->label }}</option>@endforeach
        </select></label>
    <label class="mt-4 block text-sm font-medium text-neutral-300">Operator<input type="text" value="{{ $operator->name }}" disabled class="mt-2 w-full rounded-md border border-neutral-800 bg-neutral-950 px-3 py-2.5 text-neutral-500"></label>
    <button type="submit" class="mt-6 w-full rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-neutral-950 hover:bg-amber-400">Simpan Laporan</button>
</form>
</div>
@endsection

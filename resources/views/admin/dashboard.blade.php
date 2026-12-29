@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-[1440px] p-4 md:p-6">
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-amber-500">Admin</p><h1 class="text-2xl font-semibold tracking-tight">Dashboard Rekap</h1></div>
    <div class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-neutral-800 bg-neutral-800 lg:grid-cols-4">
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Total Jam</p><p class="mt-2 text-2xl font-semibold text-amber-400 tabular-nums">{{ \App\Support\HoursFormatter::format($summary['hours']) }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Jumlah Laporan</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $summary['reports'] }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Alat Aktif</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $summary['equipment'] }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Operator Aktif</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $summary['operators'] }}</p></div>
    </div>

    <form method="GET" class="mt-6 rounded-lg border border-neutral-800 bg-neutral-900 p-4">
        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-4">
            <label class="text-sm text-neutral-300">Dari<input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 tabular-nums"></label>
            <label class="text-sm text-neutral-300">Sampai<input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 tabular-nums"></label>
            <label class="text-sm text-neutral-300">Operator<select name="operator_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="">Semua</option>@foreach($operators as $operator)<option value="{{ $operator->id }}" @selected(($filters['operator_id'] ?? '') == $operator->id)>{{ $operator->name }}</option>@endforeach</select></label>
            <label class="text-sm text-neutral-300">Alat<select name="equipment_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="">Semua</option>@foreach($equipment as $item)<option value="{{ $item->id }}" @selected(($filters['equipment_id'] ?? '') == $item->id)>{{ $item->name }}</option>@endforeach</select></label>
        </div>
        <div class="mt-3 grid gap-3 sm:grid-cols-3">
            <label class="text-sm text-neutral-300">Sort<select name="sort" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="work_date" @selected(($filters['sort'] ?? '') == 'work_date')>Tanggal</option><option value="operator" @selected(($filters['sort'] ?? '') == 'operator')>Operator</option><option value="work_hours" @selected(($filters['sort'] ?? '') == 'work_hours')>Jam Kerja</option></select></label>
            <label class="text-sm text-neutral-300">Urutan<select name="direction" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="desc" @selected(($filters['direction'] ?? '') != 'asc')>Turun</option><option value="asc" @selected(($filters['direction'] ?? '') == 'asc')>Naik</option></select></label>
            <div class="flex items-end gap-2"><button class="rounded-md bg-amber-500 px-4 py-2.5 text-sm font-semibold text-neutral-950">Filter</button><a href="{{ route('admin.dashboard') }}" class="rounded-md border border-neutral-700 px-4 py-2.5 text-sm text-neutral-300">Reset</a></div>
        </div>
        <p class="mt-3 text-xs text-neutral-500">Kosongkan tanggal dari/sampai untuk semua periode.</p>
    </form>

    <div class="mt-6 flex flex-wrap gap-2">@foreach($equipmentTabs as $index => $tab)<button type="button" data-tab-button="{{ $tab['equipment']->id }}" class="rounded-md border border-neutral-700 px-3 py-2 text-sm text-neutral-300 hover:border-amber-500 hover:text-amber-400">{{ $tab['equipment']->name }} · {{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam</button>@endforeach</div>
    @foreach($equipmentTabs as $index => $tab)
        <section id="equipment-tab-{{ $tab['equipment']->id }}" data-tab-section class="mt-4" @if($index > 0) style="display:none" @endif>
            <div class="mb-3"><h2 class="text-lg font-semibold">{{ $tab['equipment']->name }}</h2><p class="text-sm text-neutral-400">Total penggunaan {{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam pada periode/filter aktif</p></div>
            <div class="overflow-x-auto rounded-lg border border-neutral-800"><table class="min-w-full text-sm"><thead class="bg-neutral-900 text-xs uppercase tracking-wide text-neutral-400"><tr><th class="px-3 py-3 text-left">Tanggal</th><th class="px-3 py-3 text-left">Operator</th><th class="px-3 py-3 text-right">Jam</th><th class="px-3 py-3 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-neutral-800">@foreach($tab['reports'] as $report)<tr class="hover:bg-neutral-900"><td class="px-3 py-3 tabular-nums">{{ $report->work_date->format('d-m-Y') }}</td><td class="px-3 py-3">{{ $report->operator->name }}</td><td class="px-3 py-3 text-right tabular-nums">{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td><td class="px-3 py-3 text-right"><a href="{{ route('admin.reports.edit', $report) }}" class="text-amber-400">Edit / Audit</a></td></tr>@endforeach</tbody></table></div>
        </section>
    @endforeach
    @if($equipmentTabs->isEmpty())<div class="mt-6 rounded-md border border-neutral-800 bg-neutral-900 p-8 text-center text-neutral-400">Tidak ada laporan untuk filter ini.</div>@endif
</div>
<script>
document.querySelectorAll('[data-tab-button]').forEach(button => button.addEventListener('click', () => {
    document.querySelectorAll('[data-tab-section]').forEach(section => section.style.display = 'none');
    document.getElementById('equipment-tab-' + button.dataset.tabButton).style.display = 'block';
}));
</script>
@endsection

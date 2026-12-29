@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-[1440px] p-4 md:p-6">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><p class="text-xs uppercase tracking-widest text-amber-500">Admin</p><h1 class="text-2xl font-semibold tracking-tight">Dashboard Rekap</h1></div>
        <div class="flex flex-wrap gap-2 sm:justify-end">
            <a href="{{ route('admin.export', request()->query()) }}" class="rounded-md bg-amber-500 px-4 py-2.5 text-center text-sm font-semibold text-neutral-950 hover:bg-amber-400">Export Excel</a>
            <a href="{{ route('admin.backup') }}" class="rounded-md border border-amber-500 px-4 py-2.5 text-center text-sm font-semibold text-amber-400 hover:bg-amber-500 hover:text-neutral-950">Backup SQL</a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-neutral-800 bg-neutral-800 lg:grid-cols-4">
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Total Jam</p><p class="mt-2 text-2xl font-semibold text-amber-400 tabular-nums">{{ \App\Support\HoursFormatter::format($summary['hours']) }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Jumlah Laporan</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $summary['reports'] }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Alat Aktif</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $summary['equipment'] }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Operator Aktif</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $summary['operators'] }}</p></div>
    </div>

    <form method="GET" class="mt-6 rounded-lg border border-neutral-800 bg-neutral-900 p-4">
        <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-5">
            <label class="text-sm text-neutral-300">Dari<input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 tabular-nums"></label>
            <label class="text-sm text-neutral-300">Sampai<input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 tabular-nums"></label>
            <label class="text-sm text-neutral-300">Operator<select name="operator_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="">Semua</option>@foreach($operators as $operator)<option value="{{ $operator->id }}" @selected(($filters['operator_id'] ?? '') == $operator->id)>{{ $operator->name }}</option>@endforeach</select></label>
            <label class="text-sm text-neutral-300">Alat<select name="equipment_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="">Semua</option>@foreach($equipment as $item)<option value="{{ $item->id }}" @selected(($filters['equipment_id'] ?? '') == $item->id)>{{ $item->name }}</option>@endforeach</select></label>
            <label class="text-sm text-neutral-300">Customer / Project<select name="customer_project_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="">Semua</option>@foreach($customerProjects as $item)<option value="{{ $item->id }}" @selected(($filters['customer_project_id'] ?? '') == $item->id)>{{ $item->label }}</option>@endforeach</select></label>
        </div>
        <div class="mt-3 grid gap-3 sm:grid-cols-3">
            <label class="text-sm text-neutral-300">Sort<select name="sort" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="work_date" @selected(($filters['sort'] ?? '') == 'work_date')>Tanggal</option><option value="operator" @selected(($filters['sort'] ?? '') == 'operator')>Operator</option><option value="equipment" @selected(($filters['sort'] ?? '') == 'equipment')>Alat</option><option value="customer_project" @selected(($filters['sort'] ?? '') == 'customer_project')>Customer / Project</option><option value="work_hours" @selected(($filters['sort'] ?? '') == 'work_hours')>Jam Kerja</option></select></label>
            <label class="text-sm text-neutral-300">Urutan<select name="direction" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"><option value="desc" @selected(($filters['direction'] ?? '') != 'asc')>Turun</option><option value="asc" @selected(($filters['direction'] ?? '') == 'asc')>Naik</option></select></label>
            <div class="flex items-end gap-2"><button class="rounded-md bg-amber-500 px-4 py-2.5 text-sm font-semibold text-neutral-950">Filter</button><a href="{{ route('admin.dashboard') }}" class="rounded-md border border-neutral-700 px-4 py-2.5 text-sm text-neutral-300">Reset</a></div>
        </div>
        <p class="mt-3 text-xs text-neutral-500">Kosongkan tanggal dari/sampai untuk semua periode.</p>
    </form>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach($operatorTabs as $index => $tab)
            <button type="button" data-tab-button="{{ $tab['operator']->id }}" class="rounded-md border border-neutral-700 px-3 py-2 text-sm text-neutral-300 hover:border-amber-500 hover:text-amber-400">{{ $tab['operator']->name }} · {{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam</button>
        @endforeach
    </div>

    @foreach($operatorTabs as $index => $tab)
        <section id="operator-tab-{{ $tab['operator']->id }}" data-tab-section class="operator-tab mt-4" @if($index > 0) style="display:none" @endif>
            <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div><h2 class="text-lg font-semibold">{{ $tab['operator']->name }}</h2><p class="text-sm text-neutral-400">Total {{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam pada periode/filter aktif</p></div>
                <label class="text-sm text-neutral-400">Per halaman<select data-per-page class="ml-2 rounded-md border border-neutral-700 bg-neutral-950 px-2 py-1.5 tabular-nums"><option value="10">10</option><option value="20" selected>20</option><option value="50">50</option></select></label>
            </div>
            <div class="overflow-x-auto rounded-lg border border-neutral-800">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-900 text-xs uppercase tracking-wide text-neutral-400"><tr><th class="px-3 py-3 text-left">Tanggal</th><th class="px-3 py-3 text-left">Alat</th><th class="px-3 py-3 text-left">Customer / Project</th><th class="px-3 py-3 text-right">Jam</th><th class="px-3 py-3 text-right">Aksi</th></tr></thead>
                    <tbody data-table-body class="divide-y divide-neutral-800 bg-neutral-950">
                    @foreach($tab['reports'] as $report)
                        <tr data-row class="hover:bg-neutral-900"><td class="px-3 py-3 tabular-nums">{{ $report->work_date->format('d-m-Y') }}</td><td class="px-3 py-3">{{ $report->equipment->name }}</td><td class="px-3 py-3">{{ $report->customerProject->label }}</td><td class="px-3 py-3 text-right tabular-nums">{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td><td class="px-3 py-3 text-right"><a href="{{ route('admin.reports.edit', $report) }}" class="text-amber-400 hover:text-amber-300">Edit / Audit</a></td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 flex flex-col gap-2 border-t border-neutral-800 pt-3 sm:flex-row sm:items-center sm:justify-between">
                <p data-range class="text-sm text-neutral-400 tabular-nums"></p>
                <div data-page-buttons class="flex flex-wrap gap-1"></div>
            </div>
        </section>
    @endforeach
    @if($operatorTabs->isEmpty())<div class="mt-6 rounded-md border border-neutral-800 bg-neutral-900 p-8 text-center text-neutral-400">Tidak ada laporan untuk filter ini.</div>@endif
</div>
<script>
document.querySelectorAll('[data-tab-button]').forEach(button => button.addEventListener('click', () => {
    document.querySelectorAll('[data-tab-section]').forEach(section => section.style.display = 'none');
    document.getElementById('operator-tab-' + button.dataset.tabButton).style.display = 'block';
}));
document.querySelectorAll('[data-tab-section]').forEach(section => {
    const rows = [...section.querySelectorAll('[data-row]')], perPage = section.querySelector('[data-per-page]'), range = section.querySelector('[data-range]'), buttons = section.querySelector('[data-page-buttons]');
    let page = 1;
    function render() {
        const size = Number(perPage.value), pages = Math.max(1, Math.ceil(rows.length / size)), start = (page - 1) * size;
        rows.forEach((row, index) => row.style.display = index >= start && index < start + size ? '' : 'none');
        range.textContent = rows.length ? `Menampilkan ${start + 1}–${Math.min(start + size, rows.length)} dari ${rows.length} data` : 'Tidak ada data';
        buttons.innerHTML = '';
        for (let i = 1; i <= pages; i++) {
            const button = document.createElement('button'); button.textContent = i; button.className = i === page ? 'rounded-md border border-amber-500 bg-amber-500 px-3 py-2 text-sm font-semibold text-neutral-950' : 'rounded-md border border-neutral-700 px-3 py-2 text-sm text-neutral-300';
            button.addEventListener('click', () => { page = i; render(); }); buttons.appendChild(button);
        }
    }
    perPage.addEventListener('change', () => { page = 1; render(); }); render();
});
</script>
@endsection

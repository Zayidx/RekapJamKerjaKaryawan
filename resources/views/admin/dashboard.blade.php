@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-[1440px] space-y-5 p-4 md:p-6">
    <header class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-400">Ringkasan admin</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Rekap jam kerja</h1>
            <p class="mt-1 text-sm text-neutral-400">Pantau laporan, jam kerja, dan aktivitas pada periode yang dipilih.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.reports.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-neutral-950 hover:bg-amber-400">Buat Rekap</a>
            <a href="{{ route('admin.export-page') }}" class="rounded-lg border border-neutral-700 px-4 py-2 text-sm font-medium hover:bg-neutral-800">Ekspor Excel</a>
        </div>
    </header>
    <dl class="grid grid-cols-2 gap-3 tabular-nums lg:grid-cols-4">
        <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-4">
            <dt class="text-sm text-neutral-300">Total jam kerja</dt>
            <dd class="my-1 text-2xl font-semibold text-amber-400">{{ \App\Support\HoursFormatter::format($summary['hours']) }} jam</dd>
            <dd class="text-xs text-neutral-400">Sesuai filter</dd>
        </div>
        <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-4">
            <dt class="text-sm text-neutral-300">Jumlah laporan</dt>
            <dd class="my-1 text-2xl font-semibold">{{ $summary['reports'] }}</dd>
            <dd class="text-xs text-neutral-400">Sesuai filter</dd>
        </div>
        <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-4">
            <dt class="text-sm text-neutral-300">Alat aktif</dt>
            <dd class="my-1 text-2xl font-semibold">{{ $summary['equipment'] }}</dd>
            <dd class="text-xs text-neutral-400">Seluruh data</dd>
        </div>
        <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-4">
            <dt class="text-sm text-neutral-300">Operator aktif</dt>
            <dd class="my-1 text-2xl font-semibold">{{ $summary['operators'] }}</dd>
            <dd class="text-xs text-neutral-400">Seluruh data</dd>
        </div>
    </dl>

    <form method="GET" aria-label="Filter rekap" class="grid grid-cols-2 items-end gap-3 rounded-xl border border-neutral-800 bg-neutral-900 p-4 [color-scheme:dark] md:grid-cols-4 2xl:grid-cols-8">
        <input type="hidden" name="equipment_tab" id="equipment-tab-filter" value="{{ request('equipment_tab') }}">
        <label class="min-w-0 text-sm text-neutral-300">Dari<input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="mt-1 block h-11 w-full min-w-0 rounded-md border border-neutral-700 bg-neutral-950 px-2 tabular-nums"></label>
        <label class="min-w-0 text-sm text-neutral-300">Sampai<input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="mt-1 block h-11 w-full min-w-0 rounded-md border border-neutral-700 bg-neutral-950 px-2 tabular-nums"></label>
        <label class="col-span-2 md:col-span-1 min-w-0 text-sm text-neutral-300">Operator<select name="operator_id" class="mt-1 block h-11 w-full min-w-0 rounded-md border border-neutral-700 bg-neutral-950 px-2"><option value="">Semua</option>@foreach($operators as $operator)<option value="{{ $operator->id }}" @selected(($filters['operator_id'] ?? '') == $operator->id)>{{ $operator->name }}</option>@endforeach</select></label>
        <label class="col-span-2 md:col-span-1 min-w-0 text-sm text-neutral-300">Alat<select name="equipment_id" class="mt-1 block h-11 w-full min-w-0 rounded-md border border-neutral-700 bg-neutral-950 px-2"><option value="">Semua</option>@foreach($equipment as $item)<option value="{{ $item->id }}" @selected(($filters['equipment_id'] ?? '') == $item->id)>{{ $item->name }}</option>@endforeach</select></label>
        <label class="min-w-0 text-sm text-neutral-300">Urutkan menurut<select name="sort" class="mt-1 block h-11 w-full min-w-0 rounded-md border border-neutral-700 bg-neutral-950 px-2"><option value="work_date" @selected(($filters['sort'] ?? '') == 'work_date')>Tanggal</option><option value="operator" @selected(($filters['sort'] ?? '') == 'operator')>Operator</option><option value="work_hours" @selected(($filters['sort'] ?? '') == 'work_hours')>Jam Kerja</option></select></label>
        <label class="min-w-0 text-sm text-neutral-300">Urutan<select name="direction" class="mt-1 block h-11 w-full min-w-0 rounded-md border border-neutral-700 bg-neutral-950 px-2"><option value="desc" @selected(($filters['direction'] ?? '') != 'asc')>Turun</option><option value="asc" @selected(($filters['direction'] ?? '') == 'asc')>Naik</option></select></label>
        <div class="col-span-2 flex gap-2 text-sm font-medium">
            <button class="h-11 flex-1 rounded-md bg-amber-400 text-neutral-950 hover:bg-amber-300">Terapkan filter</button>
            <a href="{{ route('admin.dashboard') }}" class="rounded-md border border-neutral-700 px-4 py-3 hover:bg-neutral-800">Reset</a>
        </div>
    </form>

    <section aria-labelledby="insight-title" class="space-y-3">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 id="insight-title" class="text-lg font-semibold">Sorotan data</h2>
                <p class="text-sm text-neutral-400">Peringkat mengikuti filter di atas. Jumlah laporan menunjukkan frekuensi input, bukan jumlah hari kerja unik.</p>
            </div>
            <span class="rounded-full border border-neutral-700 px-3 py-1 text-xs text-neutral-300">{{ number_format($summary['reports'], 0, ',', '.') }} laporan dianalisis</span>
        </div>
        <div class="grid gap-3 lg:grid-cols-3">
            <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-4">
                <h3 class="font-semibold">Operator paling rajin</h3>
                <p class="mt-1 text-xs text-neutral-400">Berdasarkan jumlah laporan</p>
                <ol class="mt-4 space-y-4">
                    @forelse($topOperators as $operator)
                        <li>
                            <div class="flex items-baseline justify-between gap-3 text-sm"><span class="min-w-0 truncate">{{ $loop->iteration }}. {{ $operator['name'] }}</span><strong class="shrink-0 tabular-nums">{{ $operator['reports'] }} laporan</strong></div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-800"><div class="h-full rounded-full bg-amber-400" style="width: {{ 100 * $operator['reports'] / $topOperators->first()['reports'] }}%"></div></div>
                            <p class="mt-1 text-xs text-neutral-400">{{ \App\Support\HoursFormatter::format($operator['hours']) }} jam kerja</p>
                        </li>
                    @empty
                        <li class="text-sm text-neutral-400">Belum ada data pada filter ini.</li>
                    @endforelse
                </ol>
            </div>
            <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-4">
                <h3 class="font-semibold">Alat paling banyak digunakan</h3>
                <p class="mt-1 text-xs text-neutral-400">Berdasarkan total jam kerja</p>
                <ol class="mt-4 space-y-4">
                    @forelse($topEquipment as $tab)
                        <li>
                            <div class="flex items-baseline justify-between gap-3 text-sm"><span class="min-w-0 truncate">{{ $loop->iteration }}. {{ $tab['equipment']->name }}</span><strong class="shrink-0 tabular-nums">{{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam</strong></div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-800"><div class="h-full rounded-full bg-sky-400" style="width: {{ 100 * $tab['totalHours'] / max(1, $topEquipment->first()['totalHours']) }}%"></div></div>
                            <p class="mt-1 text-xs text-neutral-400">{{ $tab['reports']->count() }} laporan</p>
                        </li>
                    @empty
                        <li class="text-sm text-neutral-400">Belum ada data pada filter ini.</li>
                    @endforelse
                </ol>
            </div>
            <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-4">
                <h3 class="font-semibold">Customer project teratas</h3>
                <p class="mt-1 text-xs text-neutral-400">Berdasarkan total jam kerja</p>
                <ol class="mt-4 space-y-4">
                    @forelse($topProjects as $project)
                        <li>
                            <div class="flex items-baseline justify-between gap-3 text-sm"><span class="min-w-0 truncate">{{ $loop->iteration }}. {{ $project['name'] }}</span><strong class="shrink-0 tabular-nums">{{ \App\Support\HoursFormatter::format($project['hours']) }} jam</strong></div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-800"><div class="h-full rounded-full bg-emerald-400" style="width: {{ 100 * $project['hours'] / max(1, $topProjects->first()['hours']) }}%"></div></div>
                            <p class="mt-1 text-xs text-neutral-400">{{ $project['reports'] }} laporan</p>
                        </li>
                    @empty
                        <li class="text-sm text-neutral-400">Belum ada data pada filter ini.</li>
                    @endforelse
                </ol>
            </div>
        </div>
    </section>

    @if($equipmentTabs->isEmpty())
        <div class="rounded-xl border border-neutral-800 p-8 text-center">
            <p>Tidak ada laporan untuk filter ini.</p>
            <a href="{{ route('admin.dashboard') }}" class="mt-2 inline-block text-sm text-amber-400 hover:underline">Tampilkan semua laporan</a>
        </div>
    @else
        <section class="overflow-hidden rounded-xl border border-neutral-800 bg-neutral-900">
            <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                <h2 class="text-lg font-semibold">Laporan per alat</h2>
                <select aria-label="Pilih laporan alat" id="report-equipment" class="w-full rounded-lg border border-neutral-700 bg-neutral-950 p-2.5 text-sm sm:w-80">
                    @foreach($equipmentTabs as $tab)
                        <option value="equipment-{{ $tab['equipment']->id }}" @selected(request('equipment_tab') == $tab['equipment']->id)>{{ $tab['equipment']->name }} · {{ \App\Support\HoursFormatter::format($tab['totalHours']) }} jam</option>
                    @endforeach
                </select>
            </div>
            @foreach($equipmentTabs as $tab)
                <div id="equipment-{{ $tab['equipment']->id }}" data-reports class="overflow-x-auto" @if(!$loop->first) hidden @endif>
                    <table class="w-full text-left text-sm tabular-nums">
                        <caption class="sr-only">{{ $tab['equipment']->name }}</caption>
                        <thead class="bg-neutral-800 text-neutral-300">
                            <tr>
                                <th class="p-3 font-medium">Tanggal</th>
                                <th class="p-3 font-medium">Operator</th>
                                <th class="p-3 font-medium">Customer Project</th>
                                <th class="p-3 text-right font-medium">Jam</th>
                                <th class="p-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-800">
                            @if($tab['reports']->isEmpty())
                                <tr><td colspan="5" class="p-6 text-center text-neutral-400">Tidak ada rekap untuk alat ini pada filter aktif.</td></tr>
                            @endif
                            @foreach($tab['reports'] as $report)
                                <tr class="hover:bg-neutral-800/70">
                                    <td class="whitespace-nowrap p-3 text-neutral-300">{{ $report->work_date->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="p-3">{{ $report->operator->name }}</td>
                                    <td class="p-3">{{ $report->customer_project }}</td>
                                    <td class="p-3 text-right font-semibold">{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td>
                                    <td class="whitespace-nowrap p-3 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('admin.reports.edit', ['workLog' => $report] + request()->query()) }}" class="py-3 text-amber-400 hover:underline">Edit / Audit</a>
                                            <form method="POST" action="{{ route('admin.reports.destroy', ['workLog' => $report] + request()->except('equipment_tab')) }}" onsubmit="return confirm('Hapus rekap ini? Riwayat auditnya juga akan terhapus.')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="equipment_tab" value="{{ $tab['equipment']->id }}">
                                                <button type="submit" class="text-red-400 hover:underline">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </section>
        <script>
            const equipmentPicker = document.getElementById('report-equipment');
            function showEquipmentReports() {
                document.querySelectorAll('[data-reports]').forEach(panel => {
                    panel.hidden = panel.id !== equipmentPicker.value;
                });
            }
            equipmentPicker.addEventListener('change', showEquipmentReports);
            equipmentPicker.addEventListener('change', () => {
                document.getElementById('equipment-tab-filter').value = equipmentPicker.value.replace('equipment-', '');
            });
            window.addEventListener('pageshow', showEquipmentReports);
        </script>
    @endif
</div>
@endsection

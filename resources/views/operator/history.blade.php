@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl p-4 md:p-6">
<div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><p class="text-xs uppercase tracking-widest text-amber-500">Operator</p><h1 class="mt-1 text-2xl font-semibold tracking-tight">Riwayat Saya</h1><p class="mt-1 text-sm text-neutral-400">{{ $reports->total() }} laporan kerja</p></div><a href="{{ route('operator.reports.create') }}" class="rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-neutral-950">+ Input Laporan</a></div>
@if($reports->isEmpty())<div class="rounded-xl border border-neutral-800 bg-neutral-900 p-8 text-center text-sm text-neutral-400">Belum ada laporan kerja.</div>@endif
<div class="space-y-3 md:hidden">@foreach($reports as $report)<article class="rounded-xl border border-neutral-800 bg-neutral-900 p-4"><div class="flex justify-between gap-3"><p class="font-medium">{{ $report->equipment->name }}</p><strong class="shrink-0 text-amber-300 tabular-nums">{{ \App\Support\HoursFormatter::format($report->work_hours) }} jam</strong></div><p class="mt-1 break-words text-sm text-neutral-300">{{ $report->customer_project }}</p><div class="mt-3 flex justify-between border-t border-neutral-800 pt-3 text-sm"><span class="text-neutral-400 tabular-nums">{{ $report->work_date->locale('id')->translatedFormat('d M Y') }}</span><a href="{{ route('operator.reports.edit', $report) }}" class="text-amber-400">Edit</a></div></article>@endforeach</div>
<div class="hidden overflow-x-auto rounded-xl border border-neutral-800 md:block">
<table class="min-w-full text-sm">
<thead class="bg-neutral-900 text-xs uppercase tracking-wide text-neutral-400"><tr>
    <th class="px-3 py-3 text-left">Tanggal</th><th class="px-3 py-3 text-left">Alat</th><th class="px-3 py-3 text-left">Customer Project</th><th class="px-3 py-3 text-right">Jam</th><th class="px-3 py-3 text-right">Aksi</th>
</tr></thead><tbody class="divide-y divide-neutral-800">
    @foreach($reports as $report)
        <tr class="border-t border-neutral-800 hover:bg-neutral-900">
            <td class="px-3 py-3 tabular-nums">{{ $report->work_date->format('d-m-Y') }}</td>
            <td class="px-3 py-3">{{ $report->equipment->name }}</td>
            <td class="px-3 py-3">{{ $report->customer_project }}</td>
            <td class="px-3 py-3 text-right tabular-nums">{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td>
            <td class="px-3 py-3 text-right"><a href="{{ route('operator.reports.edit', $report) }}" class="text-amber-400 hover:text-amber-300">Edit</a></td>
        </tr>
    @endforeach
</tbody></table>
</div>
<div class="mt-4 border-t border-neutral-800 pt-4 text-sm text-neutral-400">
    <p class="tabular-nums">Menampilkan {{ $reports->firstItem() ?? 0 }}–{{ $reports->lastItem() ?? 0 }} dari {{ $reports->total() }} data</p>
    <div class="mt-3">{{ $reports->onEachSide(1)->links() }}</div>
</div>
</div>
@endsection

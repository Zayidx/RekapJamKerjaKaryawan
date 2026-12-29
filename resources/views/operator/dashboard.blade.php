@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl p-4 md:p-6">
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-amber-500">Operator</p><h1 class="mt-1 text-2xl font-semibold tracking-tight">Dashboard - {{ $operator->name }}</h1></div>
    <div class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-neutral-800 bg-neutral-800">
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Total Jam</p><p class="mt-2 text-2xl font-semibold text-amber-400 tabular-nums">{{ \App\Support\HoursFormatter::format($totalHours) }}</p></div>
        <div class="bg-neutral-900 p-4"><p class="text-xs uppercase text-neutral-500">Jumlah Laporan</p><p class="mt-2 text-2xl font-semibold tabular-nums">{{ $reportCount }}</p></div>
    </div>
    <div class="mt-6 flex items-center justify-between"><h2 class="text-lg font-semibold">Laporan Terbaru</h2><a href="{{ route('operator.reports.create') }}" class="rounded-md bg-amber-500 px-3 py-2 text-sm font-semibold text-neutral-950">Input Laporan</a></div>
    <div class="mt-3 overflow-x-auto rounded-lg border border-neutral-800"><table class="min-w-full text-sm"><thead class="bg-neutral-900 text-xs uppercase text-neutral-400"><tr><th class="px-3 py-3 text-left">Tanggal</th><th class="px-3 py-3 text-left">Alat</th><th class="px-3 py-3 text-left">Customer / Project</th><th class="px-3 py-3 text-right">Jam</th></tr></thead><tbody class="divide-y divide-neutral-800">@foreach($recent as $report)<tr><td class="px-3 py-3 tabular-nums">{{ $report->work_date->format('d-m-Y') }}</td><td class="px-3 py-3">{{ $report->equipment->name }}</td><td class="px-3 py-3">{{ $report->customerProject->label }}</td><td class="px-3 py-3 text-right tabular-nums">{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td></tr>@endforeach</tbody></table></div>
</div>
@endsection

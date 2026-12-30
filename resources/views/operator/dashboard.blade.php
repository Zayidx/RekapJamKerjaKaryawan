@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-4 md:p-6">
    <header class="flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-widest text-amber-400">Operator</p><h1 class="mt-1 text-2xl font-semibold">Halo, {{ $operator->name }}</h1><p class="mt-1 text-sm text-neutral-400">Ringkasan seluruh laporan kerja Anda.</p></div>
        <a href="{{ route('operator.reports.create') }}" class="rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-neutral-950 hover:bg-amber-400">+ Input Laporan</a>
    </header>
    <dl class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-5"><dt class="text-sm text-neutral-300">Total jam kerja</dt><dd class="mt-2 text-3xl font-semibold text-amber-400 tabular-nums">{{ \App\Support\HoursFormatter::format($totalHours) }} jam</dd></div>
        <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-5"><dt class="text-sm text-neutral-300">Jumlah laporan</dt><dd class="mt-2 text-3xl font-semibold tabular-nums">{{ $reportCount }}</dd></div>
    </dl>
    <section class="overflow-hidden rounded-xl border border-neutral-800 bg-neutral-900">
        <div class="flex items-center justify-between gap-3 border-b border-neutral-800 p-4"><h2 class="text-lg font-semibold">Laporan terbaru</h2><a href="{{ route('operator.history') }}" class="text-sm text-amber-400 hover:underline">Lihat semua</a></div>
        @forelse($recent as $report)
            <div class="flex flex-wrap items-start justify-between gap-2 border-b border-neutral-800 p-4 last:border-0">
                <div class="min-w-0"><p class="font-medium">{{ $report->equipment->name }}</p><p class="mt-1 break-words text-sm text-neutral-300">{{ $report->customer_project }}</p><p class="mt-1 text-xs text-neutral-400 tabular-nums">{{ $report->work_date->locale('id')->translatedFormat('d M Y') }}</p></div>
                <strong class="shrink-0 rounded-lg bg-neutral-800 px-3 py-1.5 text-sm text-amber-300 tabular-nums">{{ \App\Support\HoursFormatter::format($report->work_hours) }} jam</strong>
            </div>
        @empty
            <p class="p-8 text-center text-sm text-neutral-400">Belum ada laporan. Mulai dengan tombol Input Laporan.</p>
        @endforelse
    </section>
</div>
@endsection

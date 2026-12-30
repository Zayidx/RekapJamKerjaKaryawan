@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl p-4 md:p-6">
<div class="mb-6"><p class="text-xs uppercase tracking-widest text-amber-500">Operator</p><h1 class="mt-1 text-2xl font-semibold tracking-tight">Riwayat Saya</h1></div>
<div class="overflow-x-auto rounded-lg border border-neutral-800">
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

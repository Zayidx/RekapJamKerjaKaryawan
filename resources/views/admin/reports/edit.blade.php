@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl p-4 md:p-6">
    <div class="mb-6"><a href="{{ route('admin.dashboard', request()->query()) }}" class="text-sm text-neutral-400 hover:text-amber-400">← Kembali ke dashboard</a><p class="mt-4 text-xs uppercase tracking-widest text-amber-500">Admin</p><h1 class="mt-1 text-2xl font-semibold tracking-tight">Edit / Koreksi Laporan</h1><p class="mt-1 text-sm text-neutral-400">Setiap perubahan akan tercatat di riwayat audit.</p></div>
    <form method="POST" action="{{ route('admin.reports.update', ['workLog' => $report] + request()->query()) }}" class="rounded-lg border border-neutral-800 bg-neutral-900 p-4 md:p-6">
        @csrf @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            <label class="text-sm font-medium text-neutral-300">Operator<select name="operator_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5">@foreach($operators as $operator)<option value="{{ $operator->id }}" @selected(old('operator_id', $report->operator_id) == $operator->id)>{{ $operator->name }}</option>@endforeach</select></label>
            <label class="text-sm font-medium text-neutral-300">Alat<select name="equipment_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5">@foreach($equipment as $item)<option value="{{ $item->id }}" @selected(old('equipment_id', $report->equipment_id) == $item->id)>{{ $item->name }}</option>@endforeach</select></label>
            <label class="text-sm font-medium text-neutral-300 sm:col-span-2">Customer Project<input type="text" name="customer_project" value="{{ old('customer_project', $report->customer_project) }}" maxlength="255" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 uppercase"></label>
            <label class="text-sm font-medium text-neutral-300">Tanggal<input type="date" name="work_date" value="{{ old('work_date', $report->work_date->format('Y-m-d')) }}" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 tabular-nums"></label>
            <label class="text-sm font-medium text-neutral-300">Jam Kerja<input type="number" step="1" min="1" max="24" name="work_hours" value="{{ old('work_hours', \App\Support\HoursFormatter::format($report->work_hours)) }}" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 tabular-nums"></label>
        </div>
        <button class="mt-6 rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-neutral-950 hover:bg-amber-400">Simpan & Audit</button>
    </form>
    <form method="POST" action="{{ route('admin.reports.destroy', ['workLog' => $report] + request()->query()) }}" onsubmit="return confirm('Hapus rekap ini? Riwayat auditnya juga akan terhapus.')" class="mt-3 text-right">
        @csrf @method('DELETE')
        <button type="submit" class="rounded-md border border-red-800 px-4 py-2 text-sm text-red-400 hover:bg-red-950">Hapus Rekap</button>
    </form>
    <div class="mt-6 rounded-lg border border-neutral-800">
        <h2 class="border-b border-neutral-800 px-4 py-3 text-lg font-semibold">Audit Log</h2>
        <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-neutral-900 text-xs uppercase text-neutral-400"><tr><th class="px-3 py-3 text-left">Waktu</th><th class="px-3 py-3 text-left">User</th><th class="px-3 py-3 text-left">Field</th><th class="px-3 py-3 text-left">Lama</th><th class="px-3 py-3 text-left">Baru</th></tr></thead><tbody class="divide-y divide-neutral-800">@forelse($report->audits as $audit)<tr><td class="px-3 py-3 tabular-nums">{{ $audit->changed_at }}</td><td class="px-3 py-3">{{ $audit->user->name }}</td><td class="px-3 py-3">{{ $audit->field }}</td><td class="px-3 py-3">{{ $audit->old_value }}</td><td class="px-3 py-3">{{ $audit->new_value }}</td></tr>@empty<tr><td colspan="5" class="p-6 text-center text-neutral-400">Belum ada perubahan pada rekap ini.</td></tr>@endforelse</tbody></table></div>
    </div>
</div>
@endsection

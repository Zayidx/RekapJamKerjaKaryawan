@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-widest text-amber-500">Admin</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight">Ekspor Excel</h1>
        <p class="mt-2 text-sm text-neutral-400">Pilih periode dan filter data. Excel dibuat sebagai satu workbook dengan satu tab per alat.</p>
    </div>

    <form method="GET" action="{{ route('admin.export') }}" class="rounded-xl border border-neutral-800 bg-neutral-900 p-4 md:p-6">
        <h2 class="mb-4 text-lg font-semibold">Pilih data yang diekspor</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <label class="text-sm font-medium text-neutral-300">Dari tanggal
                <input type="date" name="date_from" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100 tabular-nums">
            </label>
            <label class="text-sm font-medium text-neutral-300">Sampai tanggal
                <input type="date" name="date_to" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100 tabular-nums">
            </label>
            <label class="text-sm font-medium text-neutral-300">Operator
                <select name="operator_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100">
                    <option value="">Semua Operator</option>
                    @foreach($operators as $operator)<option value="{{ $operator->id }}">{{ $operator->name }}</option>@endforeach
                </select>
            </label>
            <label class="text-sm font-medium text-neutral-300">Alat
                <select name="equipment_id" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-neutral-100">
                    <option value="">Semua Alat</option>
                    @foreach($equipment as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach
                </select>
            </label>
        </div>
        <div class="mt-4 rounded-md border border-neutral-800 bg-neutral-950 p-3 text-sm text-neutral-400">
            Kosongkan tanggal untuk mengambil semua periode. Jika operator/alat tidak dipilih, semua data sesuai periode akan diekspor.
        </div>
        <button type="submit" class="mt-6 w-full rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-neutral-950 hover:bg-amber-400">
            Unduh Excel
        </button>
    </form>
</div>
@endsection

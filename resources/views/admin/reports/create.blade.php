@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-2xl p-4 md:p-6">
    <header class="mb-6"><a href="{{ route('admin.dashboard') }}" class="text-sm text-neutral-400 hover:text-amber-400">← Kembali ke dashboard</a><h1 class="mt-4 text-2xl font-semibold">Buat Rekap</h1><p class="mt-1 text-sm text-neutral-400">Pilih operator dan alat, lalu isi detail pekerjaan.</p></header>
    <form method="POST" action="{{ route('admin.reports.store') }}" class="space-y-4 rounded-lg border border-neutral-800 bg-neutral-900 p-4 md:p-6">
        @csrf
        <label class="block text-sm text-neutral-300">Operator
            <select name="operator_id" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5">
                <option value="">Pilih operator</option>
                @foreach($operators as $operator)<option value="{{ $operator->id }}" @selected(old('operator_id') == $operator->id)>{{ $operator->name }}</option>@endforeach
            </select>
        </label>
        <label class="block text-sm text-neutral-300">Alat
            <select name="equipment_id" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5">
                <option value="">Pilih alat</option>
                @foreach($equipment as $item)<option value="{{ $item->id }}" @selected(old('equipment_id') == $item->id)>{{ $item->code }} - {{ $item->name }}</option>@endforeach
            </select>
        </label>
        <label class="block text-sm text-neutral-300">Customer Project<input type="text" name="customer_project" value="{{ old('customer_project') }}" required maxlength="255" class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 uppercase"></label>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm text-neutral-300">Tanggal<input type="date" name="work_date" value="{{ old('work_date') }}" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"></label>
            <label class="block text-sm text-neutral-300">Jam kerja<input type="number" name="work_hours" value="{{ old('work_hours') }}" min="1" max="24" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5"></label>
        </div>
        <button class="w-full rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-neutral-950 hover:bg-amber-400">Simpan Rekap</button>
    </form>
</div>
@endsection

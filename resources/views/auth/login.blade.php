@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-neutral-950 text-neutral-100">
    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-sm">
            <div class="mb-8 text-center">
                <p class="text-xs uppercase tracking-[0.24em] text-amber-500">Rekap Jam Kerja</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight">Masuk</h1>
            </div>
            <form method="POST" action="{{ route('login.submit') }}" class="rounded-lg border border-neutral-800 bg-neutral-900 p-5">
                @csrf
                @if($errors->any())<div role="alert" class="mb-4 rounded-md border border-red-900 bg-red-950/40 p-3 text-sm text-red-300">Email atau password salah.</div>@endif
                <label class="block text-sm font-medium text-neutral-300">Email
                    <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-sm text-neutral-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                </label>
                <label class="mt-4 block text-sm font-medium text-neutral-300">Password
                    <input type="password" name="password" required class="mt-2 w-full rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2.5 text-sm text-neutral-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                </label>
                <label class="mt-4 flex items-center gap-2 text-sm text-neutral-400"><input type="checkbox" name="remember" value="1" class="rounded border-neutral-700 bg-neutral-950 text-amber-500">Ingat saya</label>
                <button type="submit" class="mt-6 w-full rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-neutral-950 hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400">Masuk</button>
            </form>
        </div>
    </div>
</div>
@endsection

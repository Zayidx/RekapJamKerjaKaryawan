<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen bg-neutral-950 text-neutral-100 antialiased">
    @auth
        @if(auth()->user()->isAdmin())
            <aside class="fixed inset-y-0 left-0 hidden w-64 flex-col border-r border-neutral-800 bg-neutral-900 lg:flex">
                <div class="border-b border-neutral-800 px-5 py-5">
                    <p class="text-xs uppercase tracking-[0.22em] text-amber-500">Rekap Jam Kerja</p>
                    <p class="mt-1 text-sm text-neutral-400">Panel Admin</p>
                </div>
                <nav class="flex-1 space-y-1 px-3 py-4">
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Dashboard Rekap</a>
                    <a href="{{ route('admin.equipment.index') }}" class="block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">CRUD Alat</a>
                    <a href="{{ route('admin.operators.index') }}" class="block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">CRUD Operator</a>
                    <a href="{{ route('admin.customer-projects.index') }}" class="block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Customer / Project</a>
                    <a href="{{ route('admin.export') }}" class="block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Export Excel</a>
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-neutral-800 p-3">@csrf
                    <button type="submit" class="w-full rounded-md border border-neutral-700 px-3 py-2 text-sm text-neutral-400 hover:border-red-800 hover:text-red-400">Keluar</button>
                </form>
            </aside>
            <header class="sticky top-0 z-40 flex items-center justify-between border-b border-neutral-800 bg-neutral-900 px-4 py-3 lg:hidden">
                <span class="text-xs uppercase tracking-widest text-amber-500">Rekap Jam Kerja</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="rounded-md border border-neutral-700 px-3 py-2 text-xs text-neutral-300 hover:border-red-800 hover:text-red-400">Keluar</button>
                </form>
            </header>
            <header class="sticky top-0 z-40 hidden items-center justify-between border-b border-neutral-800 bg-neutral-900 px-6 py-3 lg:flex">
                <span class="text-xs uppercase tracking-widest text-neutral-500">Panel Admin</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="rounded-md border border-neutral-700 px-3 py-2 text-xs text-neutral-300 hover:border-red-800 hover:text-red-400">Keluar</button>
                </form>
            </header>
            <main class="lg:pl-64">
                @yield('content')
            </main>
        @else
            <header class="sticky top-0 z-40 hidden items-center justify-between border-b border-neutral-800 bg-neutral-900 px-6 py-3 lg:flex">
                <span class="text-xs uppercase tracking-widest text-amber-500">Rekap Jam Kerja · Operator</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="rounded-md border border-neutral-700 px-3 py-2 text-xs text-neutral-300 hover:border-red-800 hover:text-red-400">Keluar</button>
                </form>
            </header>
            <main class="pb-20">@yield('content')</main>
            <nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-neutral-800 bg-neutral-900 lg:hidden">
                <a href="{{ route('operator.reports.create') }}" class="py-3 text-center text-xs text-neutral-400 hover:text-amber-400">Input</a>
                <a href="{{ route('operator.history') }}" class="py-3 text-center text-xs text-neutral-400 hover:text-amber-400">Riwayat</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full py-3 text-xs text-neutral-400 hover:text-red-400">Keluar</button></form>
            </nav>
        @endif
    @else
        @yield('content')
    @endauth
    @if(session('success'))<div class="fixed right-4 top-4 z-50 rounded-md border border-emerald-800 bg-emerald-950 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="fixed right-4 top-16 z-50 max-w-sm rounded-md border border-red-900 bg-red-950 px-4 py-3 text-sm text-red-300">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
</body>
</html>

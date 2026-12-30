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
                    <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard', 'admin.reports.*')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Dashboard Rekap</a>
                    <a href="{{ route('admin.equipment.index') }}" @if(request()->routeIs('admin.equipment.index')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Data Alat</a>
                    <a href="{{ route('admin.operators.index') }}" @if(request()->routeIs('admin.operators.index')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Data Operator</a>
                    <a href="{{ route('admin.export-page') }}" @if(request()->routeIs('admin.export-page')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 block rounded-md px-3 py-2.5 text-sm text-neutral-300 hover:bg-neutral-800 hover:text-white">Ekspor Excel</a>
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-neutral-800 p-3">@csrf
                    <button type="submit" class="w-full rounded-md border border-neutral-700 px-3 py-2 text-sm text-neutral-400 hover:border-red-800 hover:text-red-400">Keluar</button>
                </form>
            </aside>
            <header class="sticky top-0 z-40 border-b border-neutral-800 bg-neutral-900 lg:hidden">
                <div class="flex items-center justify-between px-4 py-3">
                    <span class="text-xs uppercase tracking-widest text-amber-500">Rekap Jam Kerja · Admin</span>
                    <button type="button" data-mobile-menu-button aria-expanded="false" aria-controls="admin-mobile-menu" class="rounded-md border border-neutral-700 px-3 py-2 text-xs text-neutral-300">Menu</button>
                </div>
                <nav id="admin-mobile-menu" data-mobile-menu class="hidden border-t border-neutral-800 px-4 py-3">
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard', 'admin.reports.*')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Dashboard</a>
                        <a href="{{ route('admin.equipment.index') }}" @if(request()->routeIs('admin.equipment.index')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Alat</a>
                        <a href="{{ route('admin.operators.index') }}" @if(request()->routeIs('admin.operators.index')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Operator</a>
                        <a href="{{ route('admin.export-page') }}" @if(request()->routeIs('admin.export-page')) aria-current="page" @endif class="aria-[current=page]:bg-amber-500/15 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Ekspor Excel</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-md border border-red-900 px-3 py-2 text-xs text-red-400">Keluar</button></form>
                    </div>
                </nav>
            </header>
            <main class="pb-20 lg:pl-64 lg:pb-0">
                @yield('content')
            </main>
        @else
            <header class="sticky top-0 z-40 border-b border-neutral-800 bg-neutral-900 lg:hidden">
                <div class="flex items-center justify-between px-4 py-3">
                    <span class="text-xs uppercase tracking-widest text-amber-500">Rekap Jam Kerja · Operator</span>
                    <button type="button" data-mobile-menu-button aria-expanded="false" aria-controls="operator-mobile-menu" class="rounded-md border border-neutral-700 px-3 py-2 text-xs text-neutral-300">Menu</button>
                </div>
                <nav id="operator-mobile-menu" data-mobile-menu class="hidden border-t border-neutral-800 px-4 py-3">
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('operator.dashboard') }}" @if(request()->routeIs('operator.dashboard')) aria-current="page" @endif class="aria-[current=page]:border-amber-500 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Dashboard</a>
                        <a href="{{ route('operator.reports.create') }}" @if(request()->routeIs('operator.reports.create')) aria-current="page" @endif class="aria-[current=page]:border-amber-500 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Input Laporan</a>
                        <a href="{{ route('operator.history') }}" @if(request()->routeIs('operator.history')) aria-current="page" @endif class="aria-[current=page]:border-amber-500 aria-[current=page]:text-amber-300 rounded-md border border-neutral-700 px-3 py-2 text-center text-xs text-neutral-300">Riwayat</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-md border border-red-900 px-3 py-2 text-xs text-red-400">Keluar</button></form>
                    </div>
                </nav>
            </header>
            <header class="sticky top-0 z-40 hidden items-center justify-between border-b border-neutral-800 bg-neutral-900 px-6 py-3 lg:flex">
                <span class="text-xs uppercase tracking-widest text-amber-500">Rekap Jam Kerja · Operator</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="rounded-md border border-neutral-700 px-3 py-2 text-xs text-neutral-300 hover:border-red-800 hover:text-red-400">Keluar</button>
                </form>
            </header>
            <main class="pb-20">@yield('content')</main>
            <nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-neutral-800 bg-neutral-900 lg:hidden">
                <a href="{{ route('operator.dashboard') }}" @if(request()->routeIs('operator.dashboard')) aria-current="page" @endif class="aria-[current=page]:text-amber-300 py-3 text-center text-xs text-neutral-400 hover:text-amber-400">Dashboard</a>
                <a href="{{ route('operator.reports.create') }}" @if(request()->routeIs('operator.reports.create')) aria-current="page" @endif class="aria-[current=page]:text-amber-300 py-3 text-center text-xs text-neutral-400 hover:text-amber-400">Input</a>
                <a href="{{ route('operator.history') }}" @if(request()->routeIs('operator.history', 'operator.reports.edit')) aria-current="page" @endif class="aria-[current=page]:text-amber-300 py-3 text-center text-xs text-neutral-400 hover:text-amber-400">Riwayat</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full py-3 text-xs text-neutral-400 hover:text-red-400">Keluar</button></form>
            </nav>
        @endif
        <script>
            document.querySelectorAll('[data-mobile-menu-button]').forEach(button => {
                button.addEventListener('click', () => {
                    const menu = document.getElementById(button.getAttribute('aria-controls'));
                    const isOpen = !menu.classList.contains('hidden');
                    menu.classList.toggle('hidden', isOpen);
                    button.setAttribute('aria-expanded', String(!isOpen));
                });
            });
        </script>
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

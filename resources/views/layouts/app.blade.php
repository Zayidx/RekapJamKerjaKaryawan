<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
</head>
<body>
    @auth
        <nav>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.equipment.index') }}">Alat</a>
                <a href="{{ route('admin.operators.index') }}">Operator</a>
                <a href="{{ route('admin.customer-projects.index') }}">Customer / Project</a>
            @else
                <a href="{{ route('operator.dashboard') }}">Dashboard</a>
                <a href="{{ route('operator.history') }}">Riwayat</a>
                <a href="{{ route('operator.reports.create') }}">Input Laporan</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button>Logout</button></form>
        </nav>
    @endauth
    @if(session('success'))<p><strong>{{ session('success') }}</strong></p>@endif
    @if($errors->any())
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    <main>@yield('content')</main>
</body>
</html>

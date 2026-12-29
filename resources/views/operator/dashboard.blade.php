@extends('layouts.app')
@section('content')
<h1>Dashboard Operator - {{ $operator->name }}</h1>
<p>Total jam kerja: {{ \App\Support\HoursFormatter::format($totalHours) }}</p>
<p>Jumlah laporan: {{ $reportCount }}</p>
<h2>Laporan Terbaru</h2>
<table border="1" cellpadding="5">
    <tr><th>Tanggal</th><th>Alat</th><th>Customer / Project</th><th>Jam</th></tr>
    @foreach($recent as $report)
        <tr><td>{{ $report->work_date->format('d-m-Y') }}</td><td>{{ $report->equipment->name }}</td><td>{{ $report->customerProject->label }}</td><td>{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td></tr>
    @endforeach
</table>
@endsection

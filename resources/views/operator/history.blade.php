@extends('layouts.app')
@section('content')
<h1>Riwayat Laporan Saya</h1>
<table border="1" cellpadding="5">
    <tr><th>Tanggal</th><th>Alat</th><th>Customer / Project</th><th>Jam</th><th>Aksi</th></tr>
    @foreach($reports as $report)
        <tr>
            <td>{{ $report->work_date->format('d-m-Y') }}</td>
            <td>{{ $report->equipment->name }}</td>
            <td>{{ $report->customerProject->label }}</td>
            <td>{{ \App\Support\HoursFormatter::format($report->work_hours) }}</td>
            <td><a href="{{ route('operator.reports.edit', $report) }}">Edit</a></td>
        </tr>
    @endforeach
</table>
{{ $reports->links() }}
@endsection

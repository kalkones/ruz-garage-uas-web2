@extends('layouts.app')
@section('title', 'Dashboard Admin - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Dashboard Admin</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <i class="bi bi-people" style="font-size:1.8rem;"></i>
            <h3 class="fw-bold mt-2">{{ $totalUsers }}</h3>
            <span class="text-muted">Pengguna</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <i class="bi bi-bicycle" style="font-size:1.8rem;"></i>
            <h3 class="fw-bold mt-2">{{ $totalVehicles }}</h3>
            <span class="text-muted">Kendaraan Terdaftar</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <i class="bi bi-wrench" style="font-size:1.8rem;"></i>
            <h3 class="fw-bold mt-2">{{ $totalServiceTypes }}</h3>
            <span class="text-muted">Jenis Servis</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <i class="bi bi-journal-check" style="font-size:1.8rem;"></i>
            <h3 class="fw-bold mt-2">{{ $totalLogs }}</h3>
            <span class="text-muted">Total Riwayat Servis</span>
        </div>
    </div>
</div>

<div class="card p-3">
    <h5 class="fw-bold mb-3">Riwayat Servis Terbaru</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pengguna</th>
                    <th>Kendaraan</th>
                    <th>Jenis Servis</th>
                    <th>Biaya</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLogs as $log)
                    <tr>
                        <td>{{ $log->service_date->format('d M Y') }}</td>
                        <td>{{ $log->vehicle->user->name }}</td>
                        <td>{{ $log->vehicle->nickname }}</td>
                        <td>{{ $log->serviceType->name }}</td>
                        <td>{{ $log->cost ? 'Rp ' . number_format($log->cost, 0, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat servis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

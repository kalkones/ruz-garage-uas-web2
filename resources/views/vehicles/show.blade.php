@extends('layouts.app')
@section('title', $vehicle->nickname . ' - Ruz Garage ')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="fw-bold mb-0">{{ $vehicle->nickname }}</h4>
        <span class="text-muted">{{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }}) — {{ $vehicle->plate_number ?? '-' }}</span>
        <div class="mt-1"><i class="bi bi-speedometer2"></i> {{ number_format($vehicle->current_km) }} km</div>
    </div>
    <a href="{{ route('service-logs.create', $vehicle) }}" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Catat Servis</a>
</div>

<div class="card p-3 mb-4">
    <h5 class="fw-bold mb-3">Status PeRuz Garage an</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Jenis Servis</th>
                    <th>Servis Terakhir</th>
                    <th>Estimasi Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($statuses as $s)
                    <tr>
                        <td>{{ $s['service_type']->name }}</td>
                        <td>
                            @if($s['last_log'])
                                {{ $s['last_log']->service_date->format('d M Y') }} ({{ number_format($s['last_log']->km_at_service) }} km)
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($s['next_due_km'] || $s['next_due_date'])
                                {{ $s['next_due_km'] ? number_format($s['next_due_km']) . ' km' : '' }}
                                {{ $s['next_due_km'] && $s['next_due_date'] ? ' / ' : '' }}
                                {{ $s['next_due_date'] ? $s['next_due_date']->format('d M Y') : '' }}
                            @else
                                -
                            @endif
                        </td>
                        <td>@include('partials.status-badge', ['status' => $s['status']])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card p-3">
    <h5 class="fw-bold mb-3">Riwayat Servis</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis Servis</th>
                    <th>KM</th>
                    <th>Biaya</th>
                    <th>Bengkel</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->service_date->format('d M Y') }}</td>
                        <td>{{ $log->serviceType->name }}</td>
                        <td>{{ number_format($log->km_at_service) }}</td>
                        <td>{{ $log->cost ? 'Rp ' . number_format($log->cost, 0, ',', '.') : '-' }}</td>
                        <td>{{ $log->workshop_name ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('service-logs.edit', [$vehicle, $log]) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('service-logs.destroy', [$vehicle, $log]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus riwayat servis ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat servis untuk kendaraan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Kendaraan Saya - Ruz Garage ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Kendaraan Saya</h4>
    <a href="{{ route('vehicles.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Tambah Kendaraan</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Merk / Model</th>
                    <th>Plat</th>
                    <th>KM Saat Ini</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->nickname }}</td>
                        <td class="text-capitalize">{{ $vehicle->type }}</td>
                        <td>{{ $vehicle->brand }} {{ $vehicle->model }}</td>
                        <td>{{ $vehicle->plate_number ?? '-' }}</td>
                        <td>{{ number_format($vehicle->current_km) }} km</td>
                        <td class="text-end">
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini beserta seluruh riwayat servisnya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada kendaraan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Jenis Servis - Ruz Garage ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Master Jenis Servis</h4>
    <a href="{{ route('service-types.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Tambah Jenis Servis</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Interval KM</th>
                    <th>Interval Bulan</th>
                    <th>Deskripsi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($serviceTypes as $type)
                    <tr>
                        <td>{{ $type->name }}</td>
                        <td>{{ $type->interval_km ? number_format($type->interval_km) . ' km' : '-' }}</td>
                        <td>{{ $type->interval_months ? $type->interval_months . ' bulan' : '-' }}</td>
                        <td>{{ $type->description ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('service-types.edit', $type) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('service-types.destroy', $type) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jenis servis ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada jenis servis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard - Ruz Garage ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Kendaraan {{ auth()->user()->name }}</h4>
        <p class="text-muted">Pantau status servis dan riwayat peRuz Garage an di sini.</p>
    </div>
    <a href="{{ route('vehicles.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Tambah Kendaraan</a>
</div>

@if($vehicleData->isEmpty())
    <div class="card p-5 text-center">
        <i class="bi bi-bicycle" style="font-size:2.5rem; color:#adb5bd;"></i>
        <p class="mt-3 text-muted">Anda belum memiliki kendaraan terdaftar. Tambahkan kendaraan pertama Anda.</p>
        <div>
            <a href="{{ route('vehicles.create') }}" class="btn btn-dark">Tambah Kendaraan</a>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach($vehicleData as $data)
            <div class="col-md-6 col-lg-4">
                <div class="card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="fw-bold mb-0">{{ $data['vehicle']->nickname }}</h5>
                            <small class="text-muted">{{ $data['vehicle']->brand }} {{ $data['vehicle']->model }} ({{ $data['vehicle']->year }})</small>
                        </div>
                        @include('partials.status-badge', ['status' => $data['overall']])
                    </div>
                    <hr>
                    <p class="mb-1"><i class="bi bi-speedometer2"></i> {{ number_format($data['vehicle']->current_km) }} km</p>
                    <p class="mb-3"><i class="bi bi-card-text"></i> {{ $data['vehicle']->plate_number ?? '-' }}</p>

                    <div class="mb-3">
                        @foreach($data['statuses'] as $s)
                            <div class="d-flex justify-content-between small border-bottom py-1">
                                <span>{{ $s['service_type']->name }}</span>
                                @include('partials.status-badge', ['status' => $s['status']])
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('vehicles.show', $data['vehicle']) }}" class="btn btn-outline-dark btn-sm mt-auto">Lihat Detail</a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
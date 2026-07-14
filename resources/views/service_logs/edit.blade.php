@extends('layouts.app')
@section('title', 'Edit Servis - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Edit Riwayat Servis — {{ $vehicle->nickname }}</h4>
<div class="card p-4">
    <form method="POST" action="{{ route('service-logs.update', [$vehicle, $serviceLog]) }}">
        @csrf
        @method('PUT')
        @include('service_logs._form')
    </form>
</div>
@endsection

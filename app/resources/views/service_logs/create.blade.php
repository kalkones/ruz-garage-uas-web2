@extends('layouts.app')
@section('title', 'Catat Servis - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Catat Servis — {{ $vehicle->nickname }}</h4>
<div class="card p-4">
    <form method="POST" action="{{ route('service-logs.store', $vehicle) }}">
        @csrf
        @include('service_logs._form')
    </form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Edit Kendaraan - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Edit Kendaraan</h4>
<div class="card p-4">
    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
        @csrf
        @method('PUT')
        @include('vehicles._form')
    </form>
</div>
@endsection

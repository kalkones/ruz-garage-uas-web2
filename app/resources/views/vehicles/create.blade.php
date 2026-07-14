@extends('layouts.app')
@section('title', 'Tambah Kendaraan - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Tambah Kendaraan</h4>
<div class="card p-4">
    <form method="POST" action="{{ route('vehicles.store') }}">
        @csrf
        @include('vehicles._form')
    </form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Jenis Servis - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Tambah Jenis Servis</h4>
<div class="card p-4">
    <form method="POST" action="{{ route('service-types.store') }}">
        @csrf
        @include('service_types._form')
    </form>
</div>
@endsection

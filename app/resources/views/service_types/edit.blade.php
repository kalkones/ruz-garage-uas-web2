@extends('layouts.app')
@section('title', 'Edit Jenis Servis - Ruz Garage ')

@section('content')
<h4 class="fw-bold mb-4">Edit Jenis Servis</h4>
<div class="card p-4">
    <form method="POST" action="{{ route('service-types.update', $serviceType) }}">
        @csrf
        @method('PUT')
        @include('service_types._form')
    </form>
</div>
@endsection

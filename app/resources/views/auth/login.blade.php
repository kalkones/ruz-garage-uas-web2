@extends('layouts.app')
@section('title', 'Login - Ruz Garage ')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-4">
            <div class="text-center mb-4">
                <i class="bi bi-tools" style="font-size: 2.5rem; color:#1f2937;"></i>
                <h3 class="mt-2 fw-bold">Ruz Garage </h3>
                <p class="text-muted">Pengingat &amp; Logbook PeRuz Garage an Kendaraan</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>

            <p class="text-center mt-3 mb-0">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>

            <hr>
            <p class="text-muted small mb-0 text-center">
                Demo: admin@Ruz Garage .test / user@Ruz Garage .test — password: password123
            </p>
        </div>
    </div>
</div>
@endsection

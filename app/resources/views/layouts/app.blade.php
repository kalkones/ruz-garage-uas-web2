<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruz Garage ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f5f7fa; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .badge-aman { background-color: #198754; }
        .badge-segera { background-color: #fd7e14; }
        .badge-overdue { background-color: #dc3545; }
        .badge-nodata { background-color: #6c757d; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-radius: 12px; }
    </style>
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#1f2937;">
        <div class="container">
            <a class="navbar-brand" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">
                <i class="bi bi-tools"></i> Ruz Garage 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('service-types.index') }}">Jenis Servis</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Pengguna</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('vehicles.index') }}">Kendaraan Saya</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item d-flex align-items-center text-light me-3">
                        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

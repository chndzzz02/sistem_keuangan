<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Personal Finance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background:rgb(43, 88, 235);
            color: #fff;
            padding: 20px 15px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #667eea;
        }
        .sidebar .btn-danger {
            width: 100%;
        }
        .content {
            padding: 30px;
            flex-grow: 1;
        }
    </style>
</head>
<body>

@php
    $authPages = ['login', 'register', 'password.request', 'password.reset'];
    $currentRoute = Route::currentRouteName();
@endphp

@if (Auth::check() && !in_array($currentRoute, $authPages))
    <div class="d-flex">
        <!-- Sidebar Navigasi -->
        <nav class="sidebar">
            <h4><i class="fas fa-wallet me-2"></i> Sistem Keuangan</h4>
            <hr class="bg-white" />
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('accounts.index') }}" class="nav-link text-white">
                        <i class="fas fa-user me-2"></i> Akun
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link text-white">
                        <i class="fas fa-tags me-2"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('transactions.index') }}" class="nav-link text-white">
                        <i class="fas fa-exchange-alt me-2"></i> Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('transactions.chart') }}" class="nav-link text-white">
                        <i class="fas fa-chart-pie me-2"></i> Grafik
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-danger" type="submit">
                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Konten Utama -->
        <div class="content container-fluid">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <h2 class="mb-4">Manajemen Keuangan</h2>

            <!-- Kartu Ringkasan -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-success">
                        <div class="card-body text-center">
                            <h5 class="text-success">Total Pemasukan</h5>
                            <h3 class="fw-bold text-success">Rp{{ number_format($totalPemasukan, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-danger">
                        <div class="card-body text-center">
                            <h5 class="text-danger">Total Pengeluaran</h5>
                            <h3 class="fw-bold text-danger">Rp{{ number_format($totalPengeluaran, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h5 class="text-primary">Saldo Akhir</h5>
                            <h3 class="fw-bold text-primary">Rp{{ number_format($totalPemasukan - $totalPengeluaran, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Area Konten Tambahan -->
            @yield('content')
        </div>
    </div>
@else
    <!-- Halaman login, register, dan reset password tanpa sidebar dan dashboard -->
    <div class="container py-5" style="max-width: 400px;">
        @yield('content')
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>

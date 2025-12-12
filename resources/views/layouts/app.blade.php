<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Rawat Jalan RS')</title>
    
    <!-- Favicon: gunakan SVG rumah sakit saja -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS (global, simple & konsisten) -->
    <style>
        html, body {
            font-family: 'Poppins', Arial, sans-serif;
            background-color: #f3f7fb;
        }

        /* Layout umum */
        .main-content {
            background-color: #f7fafd;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: #27ae60;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.92);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }
        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(39, 174, 96, 0.18);
            transform: translateX(4px);
        }

        /* Card & section */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(39, 174, 96, 0.06);
            background-color: #ffffff;
        }
        .card-header {
            border-bottom: 1px solid #edf2f7;
            background-color: #ffffff;
            border-radius: 14px 14px 0 0 !important;
        }
        .card-header h6,
        .card-header .card-title {
            margin: 0;
            font-weight: 600;
            color: #1f2933;
        }

        /* Tombol utama */
        .btn-primary {
            background: #27ae60;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: #219150;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(39, 174, 96, 0.18);
        }
        .btn-outline-primary {
            color: #27ae60;
            border-color: #27ae60;
        }
        .btn-outline-primary:hover {
            background: #27ae60;
            color: #fff;
        }

        /* Table & badge */
        .table {
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 0;
            background-color: #ffffff;
        }
        .table thead {
            background-color: #f3f7fb;
        }
        .table thead th {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
        }
        .table tbody tr:hover {
            background-color: #f9fcff;
        }
        .badge {
            font-size: 0.78rem;
            padding: 5px 11px;
            border-radius: 999px;
        }

        /* Form global */
        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #d0d7e2;
            font-size: 0.95rem;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #27ae60;
            box-shadow: 0 0 0 0.12rem rgba(39, 174, 96, 0.1);
        }
        label.form-label {
            font-weight: 500;
            color: #374151;
        }

        /* Alert */
        .alert {
            border-radius: 10px;
        }

        /* Judul halaman */
        .h2 {
            font-weight: 600;
            color: #111827;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3" style="min-height: 100vh; position: relative; padding-bottom: 140px;">
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="fas fa-hospital"></i>
                            RS Rawat Jalan
                        </h4>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        @auth
                            @php($role = auth()->user()->role)
                            @if($role === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}" href="{{ route('pasien.index') }}">
                                        <i class="fas fa-user-injured me-2"></i>
                                        Data Pasien
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">
                                        <i class="fas fa-user-md me-2"></i>
                                        Data Dokter
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('jadwal-dokter.*') ? 'active' : '' }}" href="{{ route('jadwal-dokter.index') }}">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        Jadwal Dokter
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('farmasi.*') ? 'active' : '' }}" href="{{ route('farmasi.index') }}">
                                        <i class="fas fa-user-nurse me-2"></i>
                                        Data Farmasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('antrian.*') ? 'active' : '' }}" href="{{ route('antrian.index') }}">
                                        <i class="fas fa-list-ol me-2"></i>
                                        Antrian
                                    </a>
                                </li>
                            @endif

                            @if(in_array($role, ['admin','dokter']))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}" href="{{ route('rekam-medis.index') }}">
                                        <i class="fas fa-file-medical me-2"></i>
                                        Rekam Medis
                                    </a>
                                </li>
                            @endif

                            @if(in_array($role, ['admin','dokter','farmasi']))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('resep.*') ? 'active' : '' }}" href="{{ route('resep.index') }}">
                                        <i class="fas fa-prescription-bottle me-2"></i>
                                        Resep Obat
                                    </a>
                                </li>
                            @endif

                            @if(in_array($role, ['admin','farmasi']))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}">
                                        <i class="fas fa-credit-card me-2"></i>
                                        Pembayaran
                                    </a>
                                </li>
                            @endif

                            @if($role === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                        <i class="fas fa-chart-bar me-2"></i>
                                        Laporan
                                    </a>
                                </li>
                            @endif
                        @endauth
                        <li class="nav-item mt-3">
                            <a class="nav-link" href="{{ route('antrian.display') }}" target="_blank">
                                <i class="fas fa-tv me-2"></i>
                                Display Antrian
                            </a>
                        </li>
                    </ul>
                    
                    <!-- User Info & Logout Button di bagian bawah -->
                    @auth
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <div class="mb-3">
                            <div class="d-flex align-items-center text-white">
                                <i class="fas fa-user-circle me-2"></i>
                                <div>
                                    <small class="d-block text-white-50" style="font-size: 0.75rem;">Pengguna</small>
                                    <strong style="font-size: 0.9rem;">{{ auth()->user()->name }}</strong>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('page-title', 'Dashboard')</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        @yield('page-actions')
                    </div>
                </div>

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom JS -->
    <script>
        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    @yield('scripts')
</body>
</html>

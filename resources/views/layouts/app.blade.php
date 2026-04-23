{{--
    SIM KLINIK - Master Layout
    Menyediakan: Bootstrap 5, jQuery, DataTables, SweetAlert2, FontAwesome,
    tema medical-green, responsive Navbar, dan script main.js.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIM Klinik') - Sistem Informasi Manajemen Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --medical-green: #10b981;
            --medical-dark-green: #047857;
            --medical-light-green: #d1fae5;
            --medical-white: #ffffff;
            --medical-text: #1f2937;
        }
        body {
            background: linear-gradient(135deg, #ffffff 0%, #ecfdf5 50%, #d1fae5 100%);
            font-family: 'Inter', sans-serif;
            color: var(--medical-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-attachment: fixed;
        }
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .spinner-custom {
            width: 4rem;
            height: 4rem;
            border-width: 0.3rem;
            color: var(--medical-green);
        }

        /* Navbar */
        .navbar-medical {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.1);
            border-bottom: 2px solid var(--medical-light-green);
        }
        .navbar-medical .navbar-brand {
            color: var(--medical-dark-green) !important;
            font-weight: 700;
            font-size: 1.4rem;
        }
        .navbar-medical .nav-link {
            color: var(--medical-text) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px 16px !important;
            margin: 0 4px;
        }
        .navbar-medical .nav-link:hover, .navbar-medical .nav-link.active {
            background: var(--medical-light-green);
            color: var(--medical-dark-green) !important;
            transform: translateY(-1px);
        }

        /* Buttons */
        .btn-medical {
            background: linear-gradient(135deg, var(--medical-green) 0%, var(--medical-dark-green) 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
        }
        .btn-medical:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            color: white;
        }

        /* Cards */
        .card-medical {
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            backdrop-filter: blur(10px);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-medical .card-header {
            background: transparent;
            color: var(--medical-dark-green);
            border-bottom: 1px solid #f3f4f6;
            font-weight: 700;
            font-size: 1.15rem;
            padding: 20px 24px 10px 24px;
        }
        .card-medical .card-body {
            padding: 2.5rem;
        }

        /* Inputs */
        .form-control, .form-select {
            padding: 12px 16px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--medical-green);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 8px;
        }

        /* Table */
        .page-title {
            color: var(--medical-dark-green); font-weight: 700;
            margin-bottom: 0; font-size: 1.5rem;
        }
        .table thead th { 
            background-color: transparent; 
            color: #6b7280; 
            border-bottom: 2px solid #e5e7eb; 
            padding: 12px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
        
        /* Layout */
        main { flex: 1; }
        footer.footer-medical {
            background: white;
            color: var(--medical-text);
            padding: 20px 0;
            text-align: center;
            border-top: 1px solid var(--medical-light-green);
            margin-top: 40px;
        }
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        /* Modal Minimalist */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .modal-header {
            background-color: transparent !important;
            border-bottom: 1px solid #f3f4f6 !important;
            padding: 20px 24px;
        }
        .modal-header .modal-title {
            color: var(--medical-dark-green);
            font-weight: 700;
            font-size: 1.25rem;
        }
        .modal-footer {
            border-top: 1px solid #f3f4f6;
            padding: 16px 24px;
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Global Loading Overlay -->
    <div id="global-loader" class="loading-overlay">
        <div class="text-center">
            <div class="spinner-border spinner-custom mb-3" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h5 class="text-success fw-bold" style="color: var(--medical-dark-green) !important;">Memproses...</h5>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-medical sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-clinic-medical text-success me-2"></i>SIM Klinik
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="fas fa-bars text-success fa-lg"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-gauge me-1"></i> Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}"><i class="fas fa-users me-1"></i> User</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.laporan.kunjungan') }}"><i class="fas fa-chart-line me-1"></i> Laporan</a></li>
                        @elseif(auth()->user()->role === 'dokter')
                            <li class="nav-item"><a class="nav-link" href="{{ route('dokter.dashboard') }}"><i class="fas fa-gauge me-1"></i> Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('dokter.pasien.index') }}"><i class="fas fa-users me-1"></i> Daftar Pasien</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('dokter.rekam-medis.index') }}"><i class="fas fa-notes-medical me-1"></i> Rekam Medis</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('dokter.jadwal.index') }}"><i class="fas fa-calendar-check me-1"></i> Jadwal</a></li>
                        @elseif(auth()->user()->role === 'apoteker')
                            <li class="nav-item"><a class="nav-link" href="{{ route('apoteker.dashboard') }}"><i class="fas fa-gauge me-1"></i> Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('apoteker.obat.index') }}"><i class="fas fa-pills me-1"></i> Obat</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('apoteker.resep.index') }}"><i class="fas fa-prescription-bottle me-1"></i> Resep</a></li>
                        @elseif(auth()->user()->role === 'pasien')
                            <li class="nav-item"><a class="nav-link" href="{{ route('pasien.dashboard') }}"><i class="fas fa-gauge me-1"></i> Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('pasien.jadwal') }}"><i class="fas fa-calendar me-1"></i> Jadwal Dokter</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('pasien.reservasi.index') }}"><i class="fas fa-book-medical me-1"></i> Reservasi</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('pasien.riwayat') }}"><i class="fas fa-history me-1"></i> Riwayat</a></li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle text-success me-1"></i> {{ auth()->user()->name }}
                                <span class="badge bg-success bg-opacity-10 text-success ms-1 border border-success border-opacity-25">{{ ucfirst(auth()->user()->role) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm" style="border-radius: 12px; margin-top: 10px;">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-bold">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i> Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}"><i class="fas fa-user-plus me-1"></i> Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main class="container py-4">
        <div class="animate__animated animate__fadeIn">
            @yield('content')
        </div>
    </main>

    <footer class="footer-medical shadow-sm">
        <div class="container">
            <small class="text-muted text-center d-block">
                &copy; {{ date('Y') }} <strong>SIM Klinik</strong>. Dibangun dengan <i class="fas fa-heart text-danger mx-1"></i> untuk kesehatan.
            </small>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        // Loading Effect Script
        document.addEventListener('DOMContentLoaded', function() {
            const loader = document.getElementById('global-loader');
            
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (this.checkValidity()) {
                        loader.classList.add('active');
                    }
                });
            });
        });
        
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                document.getElementById('global-loader').classList.remove('active');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

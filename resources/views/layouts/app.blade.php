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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --medical-green: #10b981;
            --medical-dark-green: #047857;
            --medical-light-green: #d1fae5;
            --medical-white: #ffffff;
            --medical-text: #1f2937;
            --medical-soft-bg: #f0fdf4;
            --glass-bg: rgba(255,255,255,0.75);
            --glass-border: rgba(16,185,129,0.18);
            --shadow-sm: 0 2px 12px rgba(0,0,0,0.04);
            --shadow-md: 0 8px 32px rgba(16,185,129,0.10);
            --shadow-lg: 0 16px 48px rgba(16,185,129,0.12);
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
        }

        /* ── Base ─────────────────────────────── */
        body {
            font-family: 'Inter', sans-serif;
            color: var(--medical-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(160deg, #ffffff 0%, #ecfdf5 35%, #d1fae5 65%, #a7f3d0 100%);
            background-attachment: fixed;
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -30%;
            width: 80vw;
            height: 80vw;
            background: radial-gradient(circle, rgba(16,185,129,0.06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -40%;
            left: -20%;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(4,120,87,0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Loading Overlay ─────────────────── */
        .loading-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex; justify-content: center; align-items: center;
            opacity: 0; visibility: hidden;
            transition: all 0.3s ease;
        }
        .loading-overlay.active { opacity: 1; visibility: visible; }
        .spinner-custom { width: 4rem; height: 4rem; border-width: 0.3rem; color: var(--medical-green); }

        /* ── Navbar ───────────────────────────── */
        .navbar-medical {
            background: rgba(255,255,255,0.82) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 1px 24px rgba(16,185,129,0.08);
            padding: 10px 0;
            transition: all 0.3s ease;
            z-index: 1030;
        }
        .navbar-medical .navbar-brand {
            color: var(--medical-dark-green) !important;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
        }
        .navbar-medical .navbar-brand i {
            background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .navbar-medical .nav-link {
            color: #374151 !important;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.25s ease;
            border-radius: var(--radius-sm);
            padding: 8px 16px !important;
            margin: 0 2px;
            position: relative;
        }
        .navbar-medical .nav-link:hover,
        .navbar-medical .nav-link.active {
            background: linear-gradient(135deg, rgba(16,185,129,0.08), rgba(4,120,87,0.06));
            color: var(--medical-dark-green) !important;
            transform: translateY(-1px);
        }
        .navbar-medical .dropdown-menu {
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(20px);
            background: rgba(255,255,255,0.95);
            margin-top: 8px;
            padding: 8px;
        }
        .navbar-medical .dropdown-item {
            border-radius: var(--radius-sm);
            padding: 10px 16px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .navbar-medical .dropdown-item:hover {
            background: rgba(239,68,68,0.08);
        }

        /* ── Buttons ─────────────────────────── */
        .btn-medical {
            background: linear-gradient(135deg, var(--medical-green) 0%, var(--medical-dark-green) 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 16px rgba(16,185,129,0.25);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }
        .btn-medical::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s;
        }
        .btn-medical:hover::before { left: 100%; }
        .btn-medical:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16,185,129,0.35);
            color: white;
        }
        .btn-medical:active { transform: translateY(0); }

        .btn-outline-success {
            border-width: 2px;
            font-weight: 600;
            border-radius: var(--radius-sm);
        }

        /* ── Cards ────────────────────────────── */
        .card-medical {
            border: 1px solid rgba(16,185,129,0.08);
            border-radius: var(--radius-md);
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-medical:hover {
            box-shadow: var(--shadow-lg);
        }
        .card-medical .card-header {
            background: transparent;
            color: var(--medical-dark-green);
            border-bottom: 1px solid rgba(16,185,129,0.1);
            font-weight: 700;
            font-size: 1.1rem;
            padding: 20px 24px 12px 24px;
        }
        .card-medical .card-body { padding: 24px; }

        /* ── Page Headers ────────────────────── */
        .page-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
            padding: 24px 28px;
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(209,250,229,0.5));
            border-radius: var(--radius-md);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }
        .page-header .page-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 1.3rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
        }
        .page-header h3 {
            margin: 0;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--medical-dark-green);
            letter-spacing: -0.01em;
        }
        .page-header p { margin: 0; color: #6b7280; font-size: 0.9rem; }

        .page-title {
            color: var(--medical-dark-green);
            font-weight: 800;
            margin-bottom: 0;
            font-size: 1.4rem;
            letter-spacing: -0.01em;
        }

        /* ── Inputs ──────────────────────────── */
        .form-control, .form-select {
            padding: 11px 16px;
            border-radius: var(--radius-sm);
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background: rgba(255,255,255,0.9);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--medical-green);
            box-shadow: 0 0 0 4px rgba(16,185,129,0.1);
            background: #fff;
        }
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }
        .input-group-text {
            border-radius: var(--radius-sm) 0 0 var(--radius-sm);
            border: 2px solid #e5e7eb;
            border-right: none;
        }

        /* ── Tables ──────────────────────────── */
        .table { --bs-table-bg: transparent; }
        .table thead th {
            background: transparent;
            color: #6b7280;
            border-bottom: 2px solid #e5e7eb;
            padding: 14px 12px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
        }
        .table tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #f3f4f6;
        }
        .table-hover tbody tr:hover {
            background: rgba(16,185,129,0.04);
        }

        /* DataTables overrides */
        .dataTables_wrapper .dataTables_filter input {
            border-radius: var(--radius-sm) !important;
            border: 2px solid #e5e7eb !important;
            padding: 8px 14px !important;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--medical-green) !important;
            box-shadow: 0 0 0 3px rgba(16,185,129,0.1) !important;
        }
        .dataTables_wrapper .dataTables_length select {
            border-radius: var(--radius-sm) !important;
            border: 2px solid #e5e7eb !important;
            padding: 6px 10px !important;
        }
        .page-item.active .page-link {
            background: var(--medical-green);
            border-color: var(--medical-green);
        }
        .page-link { color: var(--medical-dark-green); border-radius: 8px !important; margin: 0 2px; }
        .page-link:hover { background: var(--medical-light-green); color: var(--medical-dark-green); }

        /* ── Badges ──────────────────────────── */
        .badge {
            font-weight: 600;
            font-size: 0.78rem;
            letter-spacing: 0.02em;
            padding: 5px 12px;
            border-radius: 8px;
        }

        /* ── Modal ────────────────────────────── */
        .modal-content {
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            box-shadow: 0 24px 64px rgba(0,0,0,0.12);
            backdrop-filter: blur(20px);
            background: rgba(255,255,255,0.97);
        }
        .modal-header {
            background: transparent !important;
            border-bottom: 1px solid rgba(16,185,129,0.1) !important;
            padding: 20px 24px;
        }
        .modal-header .modal-title {
            color: var(--medical-dark-green);
            font-weight: 700;
            font-size: 1.2rem;
        }
        .modal-footer {
            border-top: 1px solid rgba(16,185,129,0.08);
            padding: 16px 24px;
        }
        .modal-backdrop.show { opacity: 0.4; }

        /* ── Layout ───────────────────────────── */
        main { flex: 1; position: relative; z-index: 1; }
        footer.footer-medical {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            color: var(--medical-text);
            padding: 20px 0;
            text-align: center;
            border-top: 1px solid var(--glass-border);
            margin-top: 40px;
            position: relative;
            z-index: 1;
        }

        /* ── Alerts ──────────────────────────── */
        .alert {
            border-radius: var(--radius-md);
            border: none;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            backdrop-filter: blur(8px);
        }

        /* ── Stat Cards ──────────────────────── */
        .stat-card {
            border: 1px solid rgba(16,185,129,0.08);
            border-radius: var(--radius-md);
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            box-shadow: var(--shadow-sm);
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            overflow: hidden;
            position: relative;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--medical-green), var(--medical-dark-green));
            opacity: 0;
            transition: opacity 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-card .stat-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--medical-text);
            line-height: 1;
        }
        .stat-card .stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* ── Scrollbar ───────────────────────── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(16,185,129,0.2); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(16,185,129,0.35); }

        /* ── Animations ──────────────────────── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp 0.5s ease forwards; }

        /* ── Action Buttons in tables ────────── */
        .btn-action {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.2s;
            font-size: 0.85rem;
        }
        .btn-action:hover { transform: scale(1.1); }
        .btn-action-edit { background: rgba(59,130,246,0.1); color: #3b82f6; }
        .btn-action-edit:hover { background: #3b82f6; color: #fff; }
        .btn-action-delete { background: rgba(239,68,68,0.1); color: #ef4444; }
        .btn-action-delete:hover { background: #ef4444; color: #fff; }
        .btn-action-view { background: rgba(16,185,129,0.1); color: var(--medical-green); }
        .btn-action-view:hover { background: var(--medical-green); color: #fff; }
        .btn-action-print { background: rgba(139,92,246,0.1); color: #8b5cf6; }
        .btn-action-print:hover { background: #8b5cf6; color: #fff; }

        /* ── Responsive ──────────────────────── */
        @media (max-width: 768px) {
            .page-header { padding: 16px 20px; flex-direction: column; text-align: center; }
            .stat-card .stat-value { font-size: 1.4rem; }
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
            <h5 class="fw-bold" style="color: var(--medical-dark-green);">Memproses...</h5>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-medical sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-klinik.png') }}" alt="SIM Klinik"
                     style="height:38px;width:auto;object-fit:contain;">
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="fas fa-bars fa-lg" style="color: var(--medical-dark-green);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-gauge me-1"></i> Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}"><i class="fas fa-users me-1"></i> User</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.pasien.index') }}"><i class="fas fa-user-injured me-1"></i> Pasien</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.sections.index') }}"><i class="fas fa-clinic-medical me-1"></i> Poli</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.jadwals.index') }}"><i class="fas fa-calendar-alt me-1"></i> Jadwal</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.reservasi.index') }}"><i class="fas fa-book-medical me-1"></i> Reservasi</a></li>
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
                        {{-- Section/Poli selector — khusus dokter, persistent di session --}}
                        @if(auth()->user()->role === 'dokter')
                            @php
                                // Defensive: kalau migration msections belum dijalankan, jangan error.
                                // Pakai try/catch supaya navbar tetap render.
                                try {
                                    $navSections = \App\Models\Msection::aktif()->get();
                                } catch (\Throwable $e) {
                                    $navSections = collect();
                                }
                                $activeSecId = session('dokter_section_id');
                            @endphp
                            @if($navSections->isNotEmpty())
                                <li class="nav-item d-flex align-items-center me-2">
                                    <select id="navSectionSelect" class="form-select form-select-sm"
                                            style="min-width:180px;border:1px solid var(--medical-green);">
                                        <option value="">Semua Poli</option>
                                        @foreach($navSections as $s)
                                            <option value="{{ $s->id }}" @selected($activeSecId == $s->id)>{{ $s->nama }}</option>
                                        @endforeach
                                    </select>
                                </li>
                            @endif
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1" style="color: var(--medical-green);"></i> {{ auth()->user()->name }}
                                <span class="badge ms-1" style="background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); color:#fff;">{{ ucfirst(auth()->user()->role) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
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
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" style="background: rgba(209,250,229,0.8);">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:36px;height:36px;background:var(--medical-green);color:#fff;">
                    <i class="fas fa-check"></i>
                </div>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" style="background: rgba(254,226,226,0.8);">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:36px;height:36px;background:#ef4444;color:#fff;">
                    <i class="fas fa-exclamation"></i>
                </div>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main class="container py-4">
        <div class="fade-in-up">
            @yield('content')
        </div>
    </main>
    @stack('modals')
    <footer class="footer-medical">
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

        // ============================================================
        // Section Selector di Navbar (khusus dokter)
        // ============================================================
        // Ketika dokter ganti pilihan poli di navbar, persist ke session
        // via AJAX, lalu reload halaman supaya filter pasien ter-update.
        $(function () {
            $('#navSectionSelect').on('change', function () {
                const sectionId = $(this).val() || null;
                $.ajax({
                    url: '{{ url("/dokter/section/set") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        section_id: sectionId,
                    },
                })
                .done(function (res) {
                    // Reload halaman biar filter list pasien re-evaluate
                    window.location.reload();
                })
                .fail(function () {
                    Swal.fire('Gagal', 'Tidak bisa update filter poli.', 'error');
                });
            });
        });
        
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                document.getElementById('global-loader').classList.remove('active');
            }
        });

        $(document).ajaxStart(function () {
            $('#global-loader').addClass('active');
        });

        $(document).ajaxStop(function () {
            $('#global-loader').removeClass('active');
        });
    </script>

    @stack('scripts')
</body>
</html>

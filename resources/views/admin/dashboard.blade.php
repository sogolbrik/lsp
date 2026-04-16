<x-admin-main title="Dashboard Admin">
    <style>
        .welcome-text {
            color: #4a148c;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: #ffffff;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        /* Varian Warna Ikon */
        .bg-light-purple {
            background-color: #f3e5f5;
            color: #9c27b0;
        }

        .bg-light-blue {
            background-color: #e3f2fd;
            color: #2196f3;
        }

        .bg-light-orange {
            background-color: #fff3e0;
            color: #ff9800;
        }

        .bg-light-green {
            background-color: #e8f5e9;
            color: #4caf50;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            display: block;
            color: #2d3436;
        }

        .stat-label {
            color: #636e72;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-action {
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-main {
            background-color: #9c27b0;
            color: white;
            border: none;
        }

        .btn-main:hover {
            background-color: #7b1fa2;
            box-shadow: 0 4px 12px rgba(156, 39, 176, 0.3);
            color: white;
        }
    </style>

    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12 text-center text-md-start d-md-flex align-items-center justify-content-between">
                <div>
                    <h1 class="welcome-text mb-1">Halo, {{ auth()->user()->username }}! 👋</h1>
                    <p class="text-muted">Selamat datang kembali di panel kontrol SKANEGU.</p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-md-0">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-action btn-main shadow-sm">
                        Kelola Kegiatan
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-action btn-outline-danger shadow-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="stat-icon bg-light-purple">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="stat-value">2,450</span>
                    <span class="stat-label">Jumlah Siswa</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="stat-icon bg-light-blue">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <span class="stat-value">120</span>
                    <span class="stat-label">Tenaga Pengajar</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="stat-icon bg-light-orange">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <span class="stat-value">45</span>
                    <span class="stat-label">Kegiatan Aktif</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="stat-icon bg-light-green">
                        <i class="fas fa-building"></i>
                    </div>
                    <span class="stat-value">12</span>
                    <span class="stat-label">Ruang Kelas</span>
                </div>
            </div>
        </div>
    </div>
</x-admin-main>

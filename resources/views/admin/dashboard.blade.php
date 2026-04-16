<x-admin-main title="Dashboard Admin">
    <style>
        .welcome-title {
            color: #4a148c;
            font-weight: 850;
            letter-spacing: -1.5px;
        }

        .bg-purple-gradient {
            background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 100%);
        }

        .stat-card-modern {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            z-index: 1;
        }

        .stat-card-modern:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(74, 20, 140, 0.12) !important;
        }

        .icon-box-modern {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05);
        }

        .card-decoration {
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: currentColor;
            opacity: 0.03;
            border-radius: 50%;
            z-index: -1;
        }

        .btn-modern {
            border-radius: 14px;
            padding: 12px 28px;
            font-weight: 700;
            transition: 0.3s;
            border: none;
        }

        .btn-purple {
            background: #9c27b0;
            color: white;
            box-shadow: 0 4px 15px rgba(156, 39, 176, 0.2);
        }

        .btn-purple:hover {
            background: #7b1fa2;
            transform: scale(1.05);
            color: white;
        }
    </style>

    <div class="container py-5">
        <div class="row align-items-center mb-5 g-4">
            <div class="col-md-7">
                <div class="d-flex align-items-center">
                    <div class="shrink-0 d-none d-md-block me-4">
                        <div class="bg-purple-gradient rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 80px; height: 80px;">
                            <span class="text-white fs-2 fw-bold">{{ substr(auth()->user()->username, 0, 1) }}</span>
                        </div>
                    </div>
                    <div>
                        <h1 class="welcome-title display-5 mb-1">Halo, {{ auth()->user()->username }}! 👋</h1>
                        <p class="text-muted fw-medium mb-0">Kelola ekosistem digital SKANEGU dalam satu dashboard.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <div class="d-inline-flex gap-2 p-2 bg-white rounded-4 shadow-sm">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-modern btn-purple">
                        <i class="fa fa-th-large me-2"></i>Kelola Kegiatan
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-modern btn-light text-danger fw-bold">
                            <i class="fa fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card-modern shadow-sm p-4 border-0">
                    <div class="card-decoration text-primary"></div>
                    <div class="icon-box-modern bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="fw-bold mb-1" style="color: #2d3436;">2.450</h3>
                    <p class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 1px;">Jumlah Siswa</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card-modern shadow-sm p-4 border-0">
                    <div class="card-decoration text-info"></div>
                    <div class="icon-box-modern bg-info bg-opacity-10 text-info">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3 class="fw-bold mb-1" style="color: #2d3436;">120</h3>
                    <p class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 1px;">Tenaga Pengajar</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card-modern shadow-sm p-4 border-0">
                    <div class="card-decoration text-warning"></div>
                    <div class="icon-box-modern bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="fw-bold mb-1" style="color: #2d3436;">45</h3>
                    <p class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 1px;">Kegiatan Aktif</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card-modern shadow-sm p-4 border-0">
                    <div class="card-decoration text-success"></div>
                    <div class="icon-box-modern bg-success bg-opacity-10 text-success">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <h3 class="fw-bold mb-1" style="color: #2d3436;">72</h3>
                    <p class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 1px;">Ruang Kelas</p>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="p-4 rounded-5 bg-white shadow-sm border d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="p-3 bg-light rounded-4 me-3 text-purple">
                            <i class="fa fa-info-circle fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Tips Sistem</h6>
                            <p class="text-muted small mb-0">Gunakan menu "Kelola Kegiatan" untuk memperbarui informasi di landing page utama.</p>
                        </div>
                    </div>
                    {{-- <button class="btn btn-sm btn-outline-secondary rounded-pill px-3">Pelajari Lebih Lanjut</button> --}}
                </div>
            </div>
        </div>
    </div>
</x-admin-main>

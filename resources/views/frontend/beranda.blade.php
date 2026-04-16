<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SKANEGU | Beranda</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --light-purple: #f3e5f5;
            --main-purple: #9c27b0;
            --deep-purple: #6a1b9a;
        }

        .bg-purple {
            background-color: var(--main-purple);
        }

        .text-purple {
            color: var(--main-purple);
        }

        .btn-purple {
            background-color: var(--main-purple);
            color: white;
            border-radius: 8px;
        }

        .btn-purple:hover {
            background-color: var(--deep-purple);
            color: white;
        }

        .hero-section {
            padding: 50px 0;
            background: linear-gradient(rgba(156, 39, 176, 0.05), rgba(255, 255, 255, 1));
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-purple fs-3" href="#">SKANEGU</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link mx-2 fw-medium" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link mx-2 fw-medium" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link mx-2 fw-medium" href="#informasi">Informasi</a></li>
                    <li class="nav-item"><a class="btn btn-purple px-4 ms-lg-3 shadow-sm" href="/login">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h6 class="text-purple fw-bold text-uppercase tracking-wider mb-3">Selamat Datang di SMK Negeri</h6>
                    <h1 class="display-3 fw-black mb-4">Membangun Masa Depan di <span class="text-purple">SKANEGU</span></h1>
                    <p class="lead text-muted mb-5">Pusat pendidikan kejuruan yang berfokus pada inovasi, kreativitas, dan kesiapan kerja untuk mencetak generasi unggul di era digital.</p>
                    <div class="d-flex gap-3">
                        <a href="#kegiatan" class="btn btn-purple btn-lg px-4 shadow">Jelajahi Kegiatan</a>
                        <a href="#informasi" class="btn btn-outline-dark btn-lg px-4">Kontak Kami</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="position-relative">
                        <div class="bg-purple position-absolute top-0 start-0 w-100 h-100 rounded-5 rotate opacity-10" style="z-index: -1;"></div>
                        <img src="{{ asset('assets/image/melambai.png') }}" class="img-fluid rounded-5 shadow-lg" alt="Hero Image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kegiatan" class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Kegiatan <span class="text-purple">Sekolah</span></h2>
                <hr class="mx-auto bg-purple" style="width: 60px; height: 3px; opacity: 1;">
            </div>

            @if ($kegiatan->count() > 0)
                @php $terbaru = $kegiatan->first(); @endphp
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                    <div class="row g-0">
                        <div class="col-lg-7">
                            <img src="{{ Storage::url($terbaru->gambar) }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 300px;" alt="...">
                        </div>
                        <div class="col-lg-5 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5">
                                <span class="badge bg-purple mb-3 px-3">Terbaru</span>
                                <h3 class="fw-bold mb-3">{{ $terbaru->judul }}</h3>
                                <p class="text-muted mb-4">{{ Str::limit($terbaru->deskripsi, 200) }}</p>
                                <div class="d-flex align-items-center text-secondary small">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    {{ \Carbon\Carbon::parse($terbaru->tanggal)->translatedFormat('d F Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach ($kegiatan->skip(1)->take(9) as $item)
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                <img src="{{ Storage::url($item->gambar) }}" class="card-img-top" alt="..." style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">{{ $item->judul }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($item->deskripsi, 100) }}</p>
                                </div>
                                <div class="card-footer bg-transparent border-0 pb-3 text-secondary small">
                                    <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted italic">Belum ada data kegiatan untuk ditampilkan.</p>
                </div>
            @endif
        </div>
    </section>

    <section id="informasi" class="py-5" style="background-color: #f8f9fa;">
        <div class="container py-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4">
                    <div class="p-4 h-100 bg-purple text-white rounded-4 shadow">
                        <h3 class="fw-bold mb-3 text-white">Hubungi Kami</h3>
                        <p class="opacity-75 mb-4">Punya pertanyaan? Kami siap membantu memberikan informasi yang Anda butuhkan.</p>
                        <hr class="bg-white opacity-25">
                        <div class="mt-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-person-badge fs-4 me-3"></i>
                                <div>
                                    <small class="d-block opacity-75 text-white">Programmer</small>
                                    <span class="fw-medium">Muhammad Gilang Sampurno</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row h-100 g-4">
                        <div class="col-md-6">
                            <div class="bg-white p-4 rounded-4 shadow-sm border-start border-purple border-4 h-100">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-geo-alt-fill text-purple fs-4 me-3"></i>
                                    <h5 class="fw-bold mb-0">Lokasi</h5>
                                </div>
                                <p class="text-muted small mb-0">Jalan Jendral Ahmad Yani No.17, Kec. Dlanggu, Kabupaten Mojokerto, Jawa Timur 61371</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-white p-4 rounded-4 shadow-sm border-start border-purple border-4 h-100">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-telephone-fill text-purple fs-4 me-3"></i>
                                    <h5 class="fw-bold mb-0">Kontak</h5>
                                </div>
                                <p class="text-muted small mb-0">Telepon: (0321) 513093<br>Tiktok: www.tiktok.com/smkndlanggu_official</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 bg-white border-top">
        <div class="container text-center">
            <p class="mb-0 text-muted small">&copy; {{ date('Y') }} <span class="text-purple fw-bold">SKANEGU</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>

</html>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKANEGU | Beranda Modern</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/all.min.css') }}">

    <style>
        :root {
            --main-purple: #9c27b0;
            --deep-purple: #6a1b9a;
        }

        .text-purple {
            color: var(--main-purple);
        }

        .bg-purple {
            background-color: var(--main-purple);
        }

        .btn-purple {
            background-color: var(--main-purple);
            color: white;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background-color: var(--deep-purple);
            transform: translateY(-2px);
            color: white;
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .glass-nav {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8) !important;
        }

        .hero-gradient {
            background: radial-gradient(circle at top right, rgba(156, 39, 176, 0.1), transparent 400px),
                radial-gradient(circle at bottom left, rgba(156, 39, 176, 0.05), transparent 400px);
        }

        .card-hover {
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05) !important;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            shadow: 0 1rem 3rem rgba(0, 0, 0, .175) !important;
        }
    </style>
</head>

<body class="bg-white">
    <nav class="navbar navbar-expand-lg navbar-light sticky-top glass-nav border-bottom border-light">
        <div class="container">
            <a class="navbar-brand fw-bold text-purple fs-3 tracking-tighter" href="#">SKANEGU<span class="text-dark">.</span></a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#informasi">Informasi</a></li>
                    <li class="nav-item"><a class="btn btn-purple px-4 py-2 ms-lg-3 shadow-sm fw-bold" href="/login">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section hero-gradient overflow-hidden py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal">
                    <div class="badge bg-purple bg-opacity-10 text-white px-3 py-2 rounded-pill mb-4 fw-bold"><i class="fa fa-rocket me-2"></i> Future Ready School</div>
                    <h1 class="display-2 fw-bolder mb-4 ls-tight">Membangun Masa Depan di <span class="text-purple">SKANEGU</span></h1>
                    <p class="lead text-secondary mb-5 lh-lg">Pusat pendidikan kejuruan yang berfokus pada inovasi, kreativitas, dan kesiapan kerja untuk mencetak generasi unggul di era digital.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#kegiatan" class="btn btn-purple btn-lg px-5 py-3 shadow-lg">Jelajahi Kegiatan</a>
                        <a href="#informasi" class="btn btn-outline-dark btn-lg px-5 py-3 border-2">Kontak Kami</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block reveal" style="transition-delay: 200ms;">
                    <div class="position-relative p-4 text-end">
                        <img src="{{ asset('assets/image/melambai.png') }}" class="img-fluid d-inline-block transition-all" alt="Hero Image" style="max-width: 90%; transform: skewY(-2deg);">

                        <div class="position-absolute bottom-0 end-0 mb-5 me-4 p-3 bg-white shadow-lg rounded-4 text-start reveal-delayed"
                            style="min-width: 250px; border-left: 5px solid #6f42c1; transform: rotate(-2deg); z-index: 10;">
                            <h5 class="fw-bold mb-0" style="color: #333;">M. Gilang Sampurno</h5>
                            <p class="text-muted small mb-0">Siswa SKANEGU</p>

                            <div class="position-absolute top-0 end-0 p-2 opacity-25">
                                <i class="fas fa-quote-right text-purple"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kegiatan" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5 reveal">
                <h2 class="display-5 fw-bold mb-3">Kegiatan <span class="text-purple">Sekolah</span></h2>
                <div class="bg-purple mx-auto rounded-pill" style="width: 80px; height: 6px;"></div>
            </div>

            @if ($kegiatan->count() > 0)
                @php $terbaru = $kegiatan->first(); @endphp
                <div class="card border-0 shadow-lg rounded-5 overflow-hidden mb-5 reveal">
                    <div class="row g-0">
                        <div class="col-lg-7 position-relative">
                            <img src="{{ Storage::url($terbaru->gambar) }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 400px;" alt="...">
                            <div class="position-absolute top-0 start-0 m-4">
                                <span class="badge bg-white text-purple shadow-sm px-3 py-2 rounded-pill fw-bold">Terbaru</span>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex align-items-center bg-white">
                            <div class="card-body p-4 p-lg-5">
                                <h3 class="fw-bold display-6 mb-3">{{ $terbaru->judul }}</h3>
                                <p class="text-muted mb-4 fs-5">{{ Str::limit($terbaru->deskripsi, 180) }}</p>
                                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                    <div class="bg-purple bg-opacity-10 d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px;">
                                        <i class="fa fa-calendar-alt text-white"></i>
                                    </div>
                                    <span class="text-secondary fw-medium">{{ \Carbon\Carbon::parse($terbaru->tanggal)->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach ($kegiatan->skip(1)->take(9) as $item)
                        <div class="col-md-4 reveal">
                            <div class="card h-100 card-hover rounded-4 overflow-hidden shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ Storage::url($item->gambar) }}" class="card-img-top" alt="..." style="height: 240px; object-fit: cover;">
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold mb-3">{{ $item->judul }}</h5>
                                    <p class="card-text text-muted small lh-base">{{ Str::limit($item->deskripsi, 110) }}</p>
                                </div>
                                <div class="card-footer bg-white border-0 px-4 pb-4">
                                    <div class="small text-purple fw-bold">
                                        <i class="fa fa-clock me-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 reveal">
                    <div class="display-1 text-muted opacity-25 mb-3"><i class="fa fa-folder-open"></i></div>
                    <p class="text-muted fs-5">Belum ada data kegiatan untuk ditampilkan.</p>
                </div>
            @endif
        </div>
    </section>

    <section id="informasi" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-5 reveal">
                    <div class="p-5 h-100 bg-purple text-white rounded-5 shadow-xl d-flex flex-column justify-content-between position-relative overflow-hidden">
                        <div class="position-absolute top-0 end-0 p-5 opacity-10" style="transform: translate(20%, -20%);">
                            <i class="fa fa-school fa-5x"></i>
                        </div>

                        <div>
                            <h2 class="fw-bold mb-4 display-5">Mari Terhubung Dengan Kami</h2>
                            <p class="opacity-75 mb-5 fs-5">Pusat informasi dan layanan akademik SKANEGU. Kami siap membantu perjalanan pendidikan Anda.</p>
                        </div>

                        <div class="d-flex align-items-center p-3 bg-white bg-opacity-10 rounded-4 backdrop-blur">
                            <i class="fa fa-user-tie fs-2 me-3"></i>
                            <div>
                                <small class="d-block opacity-75">Full Stack Developer</small>
                                <span class="fw-bold fs-5">M. Gilang Sampurno</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-12 reveal" style="transition-delay: 100ms;">
                            <div class="bg-white p-4 rounded-5 shadow-sm border-start border-purple border-5 h-100 card-hover d-flex align-items-center">
                                <div class="bg-purple bg-opacity-10 p-4 rounded-4 me-4">
                                    <i class="fa fa-map-marker-alt text-white fs-3"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1">Lokasi Kampus</h4>
                                    <p class="text-muted mb-0">Jl. Jendral Ahmad Yani No.17, Kec. Dlanggu, Mojokerto, Jawa Timur</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 reveal" style="transition-delay: 200ms;">
                            <div class="bg-white p-4 rounded-5 shadow-sm h-100 card-hover">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-success bg-opacity-10 p-3 rounded-4 me-3">
                                        <i class="fa fa-clock text-success fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0">Jam Pelayanan</h5>
                                </div>
                                <ul class="list-unstyled mb-0 text-muted">
                                    <li class="d-flex justify-content-between mb-2">
                                        <span>Senin - Kamis</span>
                                        <span class="fw-bold">07:00 - 15:30</span>
                                    </li>
                                    <li class="d-flex justify-content-between">
                                        <span>Jumat</span>
                                        <span class="fw-bold">07:00 - 14:00</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6 reveal" style="transition-delay: 300ms;">
                            <div class="bg-white p-4 rounded-5 shadow-sm h-100 card-hover">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-4 me-3">
                                        <i class="fa fa-share-alt text-info fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0">Kontak Digital</h5>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-light rounded-3 p-2 flex-fill border"><i class="fab fa-instagram text-danger"></i></a>
                                    <a href="#" class="btn btn-light rounded-3 p-2 flex-fill border"><i class="fab fa-facebook text-primary"></i></a>
                                    <a href="#" class="btn btn-light rounded-3 p-2 flex-fill border"><i class="fab fa-whatsapp text-success"></i></a>
                                    <a href="#" class="btn btn-light rounded-3 p-2 flex-fill border"><i class="fa fa-envelope text-warning"></i></a>
                                </div>
                                <p class="small text-muted mt-3 mb-0 text-center">(0321) 513093</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-white border-top">
        <div class="container text-center">
            <h4 class="fw-bold text-purple mb-4">SKANEGU.</h4>
            <div class="d-flex justify-content-center gap-4 mb-4">
                <a href="#" class="text-secondary fs-4"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-secondary fs-4"><i class="fab fa-tiktok"></i></a>
                <a href="#" class="text-secondary fs-4"><i class="fab fa-youtube"></i></a>
            </div>
            <p class="mb-0 text-muted small">&copy; {{ date('Y') }} <span class="fw-bold">SMK Negeri Dlanggu</span>. Crafted for Excellence.</p>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/fontawesome/all.min.js') }}"></script>

    <script>
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
    </script>
</body>

</html>

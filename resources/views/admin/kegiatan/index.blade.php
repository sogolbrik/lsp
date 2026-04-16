<x-admin-main title="Data Kegiatan">
    <style>
        .bg-gradient-purple {
            background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 100%);
        }

        .bg-soft-purple {
            background-color: #f3e5f5;
        }

        .text-purple {
            color: #6a1b9a;
        }

        .table-hover tbody tr:hover {
            background-color: #fbf8ff;
            transition: 0.2s;
        }

        .card-modern {
            border: none;
            border-radius: 24px;
        }

        .img-modern {
            object-fit: cover;
            border-radius: 12px;
            transition: 0.3s;
        }

        .img-modern:hover {
            transform: scale(1.1);
        }
    </style>

    <div class="container-fluid py-4 px-lg-5">
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-gradient-purple p-4 p-md-5 rounded-5 shadow-lg position-relative overflow-hidden">

                    <div class="row align-items-center position-relative">
                        <div class="col-md-7 text-white">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-2">
                                    <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}" class="text-white opacity-75 text-decoration-none small">Dashboard</a></li>
                                    <li class="breadcrumb-item active text-white small" aria-current="page">Kegiatan</li>
                                </ol>
                            </nav>
                            <h1 class="display-5 fw-bold mb-2">Manajemen Kegiatan</h1>
                            <p class="lead opacity-75 mb-0">Arsip digital dan dokumentasi seluruh aktivitas akademik SKANEGU.</p>
                        </div>
                        <div class="col-md-5 text-md-end mt-4 mt-md-0">
                            <a href="{{ route('admin-dashboard') }}" class="btn btn-outline-light btn-lg rounded-4 px-4 py-3 fw-bold me-2 shadow-sm hover-lift">
                                <i class="fa fa-arrow-left me-2"></i> Kembali ke Dashboard
                            </a>
                            <a href="{{ route('kegiatan.create') }}" class="btn btn-light btn-lg rounded-4 px-4 py-3 fw-bold text-purple shadow-sm hover-lift">
                                <i class="fa fa-plus-circle me-2"></i> Tambah Data Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="card card-modern bg-white shadow-sm p-4 h-100">
                    <h5 class="fw-bold mb-4">Ringkasan Data</h5>
                    <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-4">
                        <div class="bg-soft-purple p-3 rounded-3 me-3 text-purple">
                            <i class="fa fa-layer-group fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Total Kegiatan</small>
                            <span class="fw-bold fs-5">{{ $kegiatan->count() }} Item</span>
                        </div>
                    </div>
                    <div class="p-3 border rounded-4 border-dashed text-center">
                        <p class="small text-muted mb-0 italic text-start">"Dokumentasi adalah kunci keberhasilan manajemen informasi sekolah."</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="card card-modern shadow-sm border-0 overflow-hidden">
                    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fa fa-list text-purple me-2"></i>Daftar Aktivitas</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light text-purple">
                                <tr>
                                    <th class="ps-4 py-3 border-0">DETAIL KEGIATAN</th>
                                    <th class="py-3 border-0">WAKTU & VISUAL</th>
                                    <th class="text-center py-3 border-0">OPSI KONTROL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kegiatan as $item)
                                    <tr>
                                        <td class="ps-4 py-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-soft-purple text-purple fw-bold rounded-circle d-flex align-items-center justify-content-center me-3"
                                                    style="width: 40px; height: 40px; min-width: 40px;">
                                                    {{ $loop->iteration }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark fs-6">{{ $item->judul ?? 'Tanpa Judul' }}</div>
                                                    <small class="text-muted d-block mt-1" style="max-width: 300px;">{{ Str::limit($item->deskripsi, 80) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @if ($item->gambar)
                                                        <img src="{{ Storage::url($item->gambar) }}" class="img-modern shadow-sm" width="70" height="45">
                                                    @else
                                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted small" style="width: 70px; height: 45px;">
                                                            <i class="fa fa-image opacity-50"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="d-block small fw-bold"><i class="fa fa-calendar-alt text-purple me-1"></i>
                                                        {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}</span>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1 mt-1"
                                                        style="font-size: 0.65rem;">TERSIMPAN</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center py-4 pe-4">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn btn-outline-warning border-0 bg-warning bg-opacity-10 btn-sm rounded-3 px-3">
                                                    <i class="fa fa-edit me-1"></i> Edit
                                                </a>
                                                <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini secara permanen?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger border-0 bg-danger bg-opacity-10 btn-sm rounded-3 px-3">
                                                        <i class="fa fa-trash-alt me-1"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <div class="py-5">
                                                <i class="fa fa-folder-open fa-4x text-muted opacity-25 mb-3"></i>
                                                <h5 class="text-muted fw-light">Belum ada arsip kegiatan terdaftar</h5>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($kegiatan->count() > 0)
                        <div class="card-footer bg-white border-0 py-3 text-center">
                            <small class="text-muted">Menampilkan total <strong>{{ $kegiatan->count() }}</strong> entri data kegiatan</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-main>

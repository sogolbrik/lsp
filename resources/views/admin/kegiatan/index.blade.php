<x-admin-main title="Data Kegiatan">
    <style>
        .page-title {
            color: #4a148c;
            font-weight: 800;
        }

        .card-table {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .table thead {
            background-color: #f8f9fa;
        }

        .table thead th {
            border-bottom: 2px solid #f3e5f5;
            color: #6a1b9a;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 1.5rem 1rem;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 1rem;
            color: #444;
            border-bottom: 1px solid #f3e5f5;
        }

        .img-preview {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-action-group {
            display: flex;
            gap: 5px;
        }

        .badge-date {
            background-color: #f3e5f5;
            color: #9c27b0;
            font-weight: 600;
            padding: 0.5em 0.8em;
            border-radius: 6px;
        }

        .btn-add {
            background-color: #9c27b0;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-add:hover {
            background-color: #7b1fa2;
            box-shadow: 0 4px 12px rgba(156, 39, 176, 0.3);
        }
    </style>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                    <div>
                        <h1 class="page-title mb-1">Manajemen Kegiatan</h1>
                        <p class="text-muted small mb-0">Kelola semua daftar kegiatan sekolah SKANEGU di sini.</p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('admin-dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 me-2">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                        <a href="{{ route('kegiatan.create') }}" class="btn btn-primary btn-add shadow-sm">
                            <i class="bi bi-plus-lg"></i> Tambah Data
                        </a>
                    </div>
                </div>

                <div class="card card-table shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="5%">No</th>
                                        <th width="20%">Judul Kegiatan</th>
                                        <th width="30%">Deskripsi</th>
                                        <th width="15%">Tanggal</th>
                                        <th width="15%">Visual</th>
                                        <th class="text-center" width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kegiatan as $item)
                                        <tr>
                                            <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                            <td>
                                                <span class="fw-bold text-dark">{{ $item->judul ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ Str::limit($item->deskripsi, 60) ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge-date small">
                                                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($item->gambar)
                                                    <img src="{{ Storage::url($item->gambar) }}" alt="img" class="img-preview">
                                                @else
                                                    <span class="text-muted small italic">No Image</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-action-group justify-content-center">
                                                    <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn btn-light border btn-sm text-warning" title="Edit">
                                                        <i class="bi bi-pencil-square"></i> Edit
                                                    </a>
                                                    <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-light border btn-sm text-danger" title="Hapus">
                                                            <i class="bi bi-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                                <p class="text-muted italic">Belum ada data kegiatan yang tersimpan.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-main>

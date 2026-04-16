<x-admin-main title="Edit Kegiatan">
    <style>
        .page-title {
            color: #4a148c;
            font-weight: 800;
        }

        .form-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #6a1b9a;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e1bee7;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #9c27b0;
            box-shadow: 0 0 0 0.25rem rgba(156, 39, 176, 0.1);
        }

        .btn-update {
            background-color: #9c27b0;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
        }

        .btn-update:hover {
            background-color: #7b1fa2;
            box-shadow: 0 5px 15px rgba(156, 39, 176, 0.3);
            color: white;
        }

        .img-container {
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #e1bee7;
            background: #fcfaff;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .img-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }

        .preview-label {
            font-size: 0.75rem;
            color: #9c27b0;
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="page-title mb-0">Edit Kegiatan</h1>
                        <p class="text-muted small">Perbarui informasi kegiatan sekolah SKANEGU.</p>
                    </div>
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card form-card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Judul Kegiatan</label>
                                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $kegiatan->judul) }}" required>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Pelaksanaan</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $kegiatan->tanggal) }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Ganti Gambar (Opsional)</label>
                                    <input type="file" name="gambar" id="input-gambar" class="form-control" accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted" style="font-size: 0.7rem">*Biarkan kosong jika tidak ingin mengubah gambar</small>
                                </div>

                                <div class="col-12 mb-4">
                                    <div class="row g-3">
                                        <div class="col-6 text-center">
                                            <span class="preview-label">Gambar Saat Ini</span>
                                            <div class="img-container">
                                                @if ($kegiatan->gambar)
                                                    <img src="{{ Storage::url($kegiatan->gambar) }}" alt="Current Image">
                                                @else
                                                    <span class="text-muted small">Tidak ada gambar</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6 text-center">
                                            <span class="preview-label">Preview Gambar Baru</span>
                                            <div class="img-container" style="border-style: dashed;">
                                                <img id="preview-img" src="#" alt="Preview" style="display: none;">
                                                <div id="placeholder-text" class="text-muted small italic">
                                                    Belum ada perubahan
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-grid">
                                    <button class="btn btn-update" type="submit">
                                        <i class="bi bi-check-circle"></i> Perbarui Data
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview-img');
            const placeholder = document.getElementById('placeholder-text');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                placeholder.style.display = 'block';
            }
        }
    </script>
</x-admin-main>

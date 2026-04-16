<x-admin-main title="Tambah Kegiatan">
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

        .btn-save {
            background-color: #9c27b0;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
        }

        .btn-save:hover {
            background-color: #7b1fa2;
            box-shadow: 0 5px 15px rgba(156, 39, 176, 0.3);
            color: white;
        }

        .image-preview-wrapper {
            width: 100%;
            height: 200px;
            border: 2px dashed #e1bee7;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #fcfaff;
            margin-top: 10px;
        }

        #preview-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
            display: none;
        }

        .preview-placeholder {
            color: #9c27b0;
            text-align: center;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="page-title mb-0">Tambah Kegiatan</h1>
                        <p class="text-muted small">Lengkapi detail kegiatan sekolah di bawah ini.</p>
                    </div>
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card form-card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Judul Kegiatan</label>
                                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Lomba Kebersihan Kelas" value="{{ old('judul') }}" required>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail kegiatan..." required>{{ old('deskripsi') }}</textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Pelaksanaan</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Unggah Gambar</label>
                                    <input type="file" name="gambar" id="input-gambar" class="form-control" accept="image/*" required onchange="previewImage(this)">
                                </div>

                                <div class="col-12 mb-4">
                                    <p class="form-label">Preview Gambar</p>
                                    <div class="image-preview-wrapper">
                                        <img id="preview-img" src="#" alt="Preview">
                                        <div class="preview-placeholder">
                                            <i class="bi bi-image-fill d-block fs-1"></i>
                                            <span class="small">Belum ada gambar terpilih</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-grid">
                                    <button class="btn btn-save" type="submit">
                                        <i class="bi bi-cloud-upload"></i> Simpan Kegiatan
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
            const placeholder = document.querySelector('.preview-placeholder');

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

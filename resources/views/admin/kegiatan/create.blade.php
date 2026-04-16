<x-admin-main title="Tambah Kegiatan">
    <style>
        .bg-purple-gradient {
            background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 100%);
        }

        .text-purple {
            color: #6a1b9a;
        }

        .form-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6a1b9a;
            font-weight: 700;
        }

        .custom-input {
            border: 2px solid #f3e5f5;
            border-radius: 12px;
            padding: 12px 16px;
            transition: 0.3s;
        }

        .custom-input:focus {
            border-color: #9c27b0;
            box-shadow: 0 0 0 0.25rem rgba(156, 39, 176, 0.1);
            background-color: #fbf8ff;
        }

        .upload-zone {
            border: 2px dashed #e1bee7;
            background: #fdfbff;
            border-radius: 16px;
            transition: 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            min-height: 200px;
        }

        .upload-zone:hover {
            border-color: #9c27b0;
            background: #f3e5f5;
        }

        #preview-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
            border-radius: 14px;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-purple-gradient p-4 p-md-5 rounded-5 shadow-lg mb-n5 position-relative z-index-1" style="z-index: 2;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div class="text-white">
                            <h1 class="fw-bold mb-1"><i class="fa fa-plus-circle me-2"></i>Tambah Kegiatan</h1>
                            <p class="opacity-75 mb-0 small">Publikasikan dokumentasi kegiatan terbaru untuk warga SKANEGU.</p>
                        </div>
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-light btn-sm rounded-pill px-4 py-2 mt-3 mt-md-0 fw-bold text-purple shadow-sm">
                            <i class="fa fa-arrow-left me-1"></i> Kembali ke List
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-xl rounded-5 pt-5 overflow-hidden">
                    <div class="card-body p-4 p-md-5 mt-4">
                        <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-7">
                                    <div class="mb-4">
                                        <label class="form-label d-flex align-items-center">
                                            <i class="fa fa-heading me-2"></i> Judul Utama
                                        </label>
                                        <input type="text" name="judul" class="form-control custom-input" placeholder="Masukkan judul yang menarik..." value="{{ old('judul') }}" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label d-flex align-items-center">
                                            <i class="fa fa-align-left me-2"></i> Deskripsi Kegiatan
                                        </label>
                                        <textarea name="deskripsi" class="form-control custom-input" rows="6" placeholder="Ceritakan apa yang terjadi pada kegiatan ini..." required>{{ old('deskripsi') }}</textarea>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label d-flex align-items-center">
                                            <i class="fa fa-calendar-day me-2"></i> Tanggal Pelaksanaan
                                        </label>
                                        <input type="date" name="tanggal" class="form-control custom-input" value="{{ old('tanggal') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label d-flex align-items-center">
                                        <i class="fa fa-image me-2"></i> Visual Dokumentasi
                                    </label>

                                    <div class="upload-zone d-flex align-items-center justify-content-center p-2 mb-3" onclick="document.getElementById('input-gambar').click()">
                                        <img id="preview-img" src="#" alt="Preview">
                                        <div id="placeholder-text" class="text-center p-4">
                                            <i class="fa fa-cloud-upload-alt fa-3x text-purple opacity-25 mb-3"></i>
                                            <p class="text-muted small mb-0">Klik untuk pilih gambar atau tarik file ke sini</p>
                                            <span class="badge bg-soft-purple text-purple mt-2">JPG, PNG up to 2MB</span>
                                        </div>
                                    </div>

                                    <input type="file" name="gambar" id="input-gambar" class="d-none" accept="image/*" required onchange="previewImage(this)">

                                    <div class="bg-light p-3 rounded-4 border border-dashed text-muted" style="font-size: 0.75rem;">
                                        <ul class="mb-0 ps-3">
                                            <li>Gunakan gambar dengan orientasi Landscape.</li>
                                            <li>Pastikan pencahayaan gambar cukup jelas.</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-12 mt-5">
                                    <hr class="opacity-10 mb-4">
                                    <div class="d-flex justify-content-end">
                                        <button type="reset" class="btn btn-light rounded-4 px-4 me-2 fw-bold text-muted">Reset</button>
                                        <button class="btn bg-purple-gradient text-white rounded-4 px-5 py-3 fw-bold shadow-lg border-0" type="submit">
                                            <i class="fa fa-save me-2"></i> Simpan Data Kegiatan
                                        </button>
                                    </div>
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
            }
        }
    </script>
</x-admin-main>

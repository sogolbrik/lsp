<x-admin-main title="Edit Kegiatan">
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

        .img-preview-box {
            border-radius: 16px;
            height: 160px;
            overflow: hidden;
            background: #fdfbff;
            border: 2px solid #f3e5f5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .img-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .border-dashed {
            border-style: dashed !important;
            border-color: #e1bee7 !important;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-purple-gradient p-4 p-md-5 rounded-5 shadow-lg mb-n5 position-relative z-index-2" style="z-index: 2;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div class="text-white">
                            <h1 class="fw-bold mb-1"><i class="fa fa-edit me-2"></i>Edit Kegiatan</h1>
                            <p class="opacity-75 mb-0 small">ID Kegiatan: #{{ $kegiatan->id }} — Perbarui dokumentasi dengan informasi valid.</p>
                        </div>
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-light btn-sm rounded-pill px-4 py-2 mt-3 mt-md-0 fw-bold text-purple shadow-sm">
                            <i class="fa fa-arrow-left me-1"></i> Batal & Kembali
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-xl rounded-5 pt-5">
                    <div class="card-body p-4 p-md-5 mt-4">
                        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <div class="col-md-7">
                                    <div class="mb-4">
                                        <label class="form-label d-flex align-items-center">
                                            <i class="fa fa-tag me-2"></i> Judul Kegiatan
                                        </label>
                                        <input type="text" name="judul" class="form-control custom-input" value="{{ old('judul', $kegiatan->judul) }}" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label d-flex align-items-center">
                                            <i class="fa fa-align-left me-2"></i> Deskripsi
                                        </label>
                                        <textarea name="deskripsi" class="form-control custom-input" rows="5" required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label d-flex align-items-center">
                                            <i class="fa fa-calendar-alt me-2"></i> Tanggal Pelaksanaan
                                        </label>
                                        <input type="date" name="tanggal" class="form-control custom-input" value="{{ old('tanggal', $kegiatan->tanggal) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label d-flex align-items-center">
                                        <i class="fa fa-images me-2"></i> Visual Dokumentasi
                                    </label>

                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="img-preview-box shadow-sm mb-1">
                                                @if ($kegiatan->gambar)
                                                    <img src="{{ Storage::url($kegiatan->gambar) }}" alt="Current">
                                                @else
                                                    <i class="fa fa-image opacity-25 fa-2x"></i>
                                                @endif
                                            </div>
                                            <small class="text-muted d-block text-center" style="font-size: 0.65rem;">Versi Saat Ini</small>
                                        </div>
                                        <div class="col-6 text-center">
                                            <div class="img-preview-box border-dashed mb-1">
                                                <img id="preview-img" src="#" alt="New Preview" style="display: none;">
                                                <i id="placeholder-icon" class="fa fa-sync opacity-25 fa-2x"></i>
                                            </div>
                                            <small class="text-purple fw-bold d-block text-center" style="font-size: 0.65rem;">Preview Baru</small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <input type="file" name="gambar" id="input-gambar" class="form-control custom-input" accept="image/*" onchange="previewImage(this)">
                                        <div class="bg-light p-3 rounded-4 mt-2 border border-dashed">
                                            <p class="small text-muted mb-0" style="font-size: 0.75rem;">
                                                <i class="fa fa-info-circle me-1"></i> Biarkan kosong jika Anda tidak ingin mengganti gambar yang sudah ada.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-5">
                                    <hr class="opacity-10 mb-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" onclick="history.back()" class="btn btn-light rounded-4 px-4 fw-bold text-muted border">Batalkan</button>
                                        <button class="btn bg-purple-gradient text-white rounded-4 px-5 py-3 fw-bold shadow-lg border-0" type="submit">
                                            <i class="fa fa-save me-2"></i> Simpan Perubahan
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
            const icon = document.getElementById('placeholder-icon');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    icon.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-admin-main>

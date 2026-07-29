@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-clipboard-check-fill me-2"></i>Form Pemeriksaan Dry & Clean Kompartemen Mobil Tangki
                    </h5>
                </div>
                <div class="card-body p-4">

                    <!-- Alert Validasi Error -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Mohon lengkapi semua bidang form yang wajib diisi.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('pemeriksaan.store') }}" method="POST">
                        @csrf

                        <!-- ========================================== -->
                        <!-- 1. DATA UMUM PEMERIKSAAN                    -->
                        <!-- ========================================== -->
                        <h6 class="fw-bold text-secondary mb-3 border-bottom pb-2">
                            <i class="bi bi-truck me-1"></i> Informasi Mobil Tangki & AMT
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">No. Polisi <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_polisi" class="form-control text-uppercase" placeholder="Contoh: R 1234 AB" value="{{ old('nomor_polisi') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Nama AMT <span class="text-danger">*</span></label>
                                <input type="text" name="nama_amt" class="form-control text-uppercase" placeholder="Nama Awak Mobil Tangki" value="{{ old('nama_amt') }}" required>
                            </div>

                        <!-- ========================================== -->
                        <!-- 2. KELOMPOK INSPEKSI KOMPARTEMENT         -->
                        <!-- ========================================== -->
                        <h6 class="fw-bold text-secondary mb-3 border-bottom pb-2">
                            <i class="bi bi-droplet-fill me-1"></i> Hasil Inspeksi Air Kompartemen (Water Free)
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kompartemen 1 <span class="text-danger">*</span></label>
                                <select name="compartment_1" class="form-select" required>
                                    <option value="Dry & Clean" {{ old('compartment_1') == 'Dry & Clean' ? 'selected' : '' }}>Dry & Clean</option>
                                    <option value="Not Dry & Clean" {{ old('compartment_1') == 'Not Dry & Clean' ? 'selected' : '' }}>Not Dry & Clean</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kompartemen 2 <small class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="compartment_2" class="form-select">
                                    <option value="">-- Pilih Jika Ada --</option>
                                    <option value="Dry & Clean" {{ old('compartment_2') == 'Dry & Clean' ? 'selected' : '' }}>Dry & Clean</option>
                                    <option value="Not Dry & Clean" {{ old('compartment_2') == 'Not Dry & Clean' ? 'selected' : '' }}>Not Dry & Clean</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kompartemen 3 <small class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="compartment_3" class="form-select">
                                    <option value="">-- Pilih Jika Ada --</option>
                                    <option value="Dry & Clean" {{ old('compartment_3') == 'Dry & Clean' ? 'selected' : '' }}>Dry & Clean</option>
                                    <option value="Not Dry & Clean" {{ old('compartment_3') == 'Not Dry & Clean' ? 'selected' : '' }}>Not Dry & Clean</option>
                                </select>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- 3. KELOMPOK NAMA PRODUK (DROPDOWN OPTION)  -->
                        <!-- ========================================== -->
                        <h6 class="fw-bold text-secondary mb-3 border-bottom pb-2">
                            <i class="bi bi-box-seam me-1"></i> Nama Produk per Kompartemen
                        </h6>
                        <div class="row g-3 mb-4">
                            <!-- Produk Kompartemen 1 -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Produk 1 <small class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="produk_1" class="form-select">
                                    <option value="">-- Pilih Jenis Produk --</option>
                                    <option value="Pertalite" {{ old('produk_1') == 'Pertalite' ? 'selected' : '' }}>Pertalite</option>
                                    <option value="Pertamax" {{ old('produk_1') == 'Pertamax' ? 'selected' : '' }}>Pertamax</option>
                                    <option value="Pertamax Turbo" {{ old('produk_1') == 'Pertamax Turbo' ? 'selected' : '' }}>Pertamax Turbo</option>
                                    <option value="Solar / Biosolar" {{ old('produk_1') == 'Solar / Biosolar' ? 'selected' : '' }}>Solar / Biosolar</option>
                                    <option value="Dexlite" {{ old('produk_1') == 'Dexlite' ? 'selected' : '' }}>Dexlite</option>
                                    <option value="Pertamina Dex" {{ old('produk_1') == 'Pertamina Dex' ? 'selected' : '' }}>Pertamina Dex</option>
                                </select>
                            </div>

                            <!-- Produk Kompartemen 2 -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Produk 2 <small class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="produk_2" class="form-select">
                                    <option value="">-- Pilih Jenis Produk --</option>
                                    <option value="Pertalite" {{ old('produk_2') == 'Pertalite' ? 'selected' : '' }}>Pertalite</option>
                                    <option value="Pertamax" {{ old('produk_2') == 'Pertamax' ? 'selected' : '' }}>Pertamax</option>
                                    <option value="Pertamax Turbo" {{ old('produk_2') == 'Pertamax Turbo' ? 'selected' : '' }}>Pertamax Turbo</option>
                                    <option value="Solar / Biosolar" {{ old('produk_2') == 'Solar / Biosolar' ? 'selected' : '' }}>Solar / Biosolar</option>
                                    <option value="Dexlite" {{ old('produk_2') == 'Dexlite' ? 'selected' : '' }}>Dexlite</option>
                                    <option value="Pertamina Dex" {{ old('produk_2') == 'Pertamina Dex' ? 'selected' : '' }}>Pertamina Dex</option>
                                </select>
                            </div>

                            <!-- Produk Kompartemen 3 (Opsional) -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Produk 3 <small class="text-muted fw-normal">(Opsional)</small></label>
                                <select name="produk_3" class="form-select">
                                    <option value="">-- Pilih Jika Ada --</option>
                                    <option value="Pertalite" {{ old('produk_3') == 'Pertalite' ? 'selected' : '' }}>Pertalite</option>
                                    <option value="Pertamax" {{ old('produk_3') == 'Pertamax' ? 'selected' : '' }}>Pertamax</option>
                                    <option value="Pertamax Turbo" {{ old('produk_3') == 'Pertamax Turbo' ? 'selected' : '' }}>Pertamax Turbo</option>
                                    <option value="Solar / Biosolar" {{ old('produk_3') == 'Solar / Biosolar' ? 'selected' : '' }}>Solar / Biosolar</option>
                                    <option value="Dexlite" {{ old('produk_3') == 'Dexlite' ? 'selected' : '' }}>Dexlite</option>
                                    <option value="Pertamina Dex" {{ old('produk_3') == 'Pertamina Dex' ? 'selected' : '' }}>Pertamina Dex</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                                <label class="form-label fw-bold">Status Kelayakan Operasional <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="Layak Beroperasi" {{ old('status') == 'Layak Beroperasi' ? 'selected' : '' }}>Layak Beroperasi</option>
                                    <option value="Tidak Layak Beroperasi" {{ old('status') == 'Tidak Layak Beroperasi' ? 'selected' : '' }}>Tidak Layak Beroperasi</option>
                                </select>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- 4. AMBIL FOTO REAL-TIME (DI ATAS TTD)       -->
                        <!-- ========================================== -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold text-secondary mb-0">
                                    <i class="bi bi-camera-fill me-1"></i>
                                    Ambil Foto Pemeriksaan Kompartemen (Min: 1, Max: 3) <span class="text-danger">*</span>
                                </label>
                                <span id="photo-counter" class="badge bg-primary fs-6">0 / 3 Foto</span>
                            </div>

                            <div class="border rounded p-3 text-center bg-light">
                                <video id="webcam" autoplay playsinline class="shadow-sm mb-2 img-fluid rounded" style="max-width:320px; display:none;"></video>
                                <canvas id="photo-canvas" style="display:none;"></canvas>

                                <div class="mt-2 d-flex justify-content-center gap-2 flex-wrap">
                                    <button type="button" id="btn-start-camera" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-camera"></i> Buka Kamera HP/Web
                                    </button>
                                    <button type="button" id="btn-take-photo" class="btn btn-success btn-sm" style="display:none;">
                                        <i class="bi bi-camera-fill me-1"></i> Ambil Foto
                                    </button>
                                </div>

                                <div id="photo-gallery" class="row g-2 mt-3"></div>
                                <div id="hidden-photo-inputs"></div>

                                <div id="min-photo-alert" class="alert alert-warning mt-3 mb-0 py-2 text-center" style="font-size: 0.875rem;">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Wajib mengambil <strong>minimal 1 foto kompartemen</strong>.
                                </div>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- 5. TANDA TANGAN AMT (DI BAWAH FOTO)        -->
                        <!-- ========================================== -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary mb-1">
                                <i class="bi bi-pen-fill me-1"></i> Tanda Tangan AMT (Verifikasi) <span class="text-danger">*</span>
                            </label>
                            <div class="border rounded p-2 bg-light text-center">
                                <div class="position-relative d-inline-block w-100" style="max-width: 400px;">
                                    <canvas id="signature-pad" class="border rounded bg-white shadow-sm" style="width: 100%; height: 160px; touch-action: none;"></canvas>
                                    <input type="hidden" name="tanda_tangan" id="tanda_tangan">
                                </div>
                                <div class="mt-2">
                                    <button type="button" id="clear-signature" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-eraser-fill me-1"></i> Hapus Tanda Tangan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- 6. TOMBOL SUBMIT & RESET                   -->
                        <!-- ========================================== -->
                        <div class="d-grid d-md-flex justify-content-end gap-2 pt-2 border-top">
                            <button type="reset" id="reset-form" class="btn btn-outline-secondary btn-sm px-4">
                                <i class="bi bi-x-lg"></i> Reset Form
                            </button>

                            <button type="submit" id="btn-submit" class="btn btn-primary btn-sm px-4 fw-bold">
                                <i class="bi bi-floppy-fill me-1"></i> Simpan Pemeriksaan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
// ==========================================
// 1. SIGNATURE PAD
// ==========================================
const canvas = document.getElementById('signature-pad');
let signaturePad;

if (canvas) {
    signaturePad = new SignaturePad(canvas);

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const data = signaturePad.toData();

        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);

        signaturePad.clear();
        signaturePad.fromData(data);
    }

    resizeCanvas();
    window.addEventListener("resize", resizeCanvas);

    document.getElementById("clear-signature").addEventListener("click", function() {
        signaturePad.clear();
    });
}

// ==========================================
// 2. KAMERA REAL-TIME (MIN 2, MAX 3)
// ==========================================
const video = document.getElementById('webcam');
const photoCanvas = document.getElementById('photo-canvas');
const btnStartCamera = document.getElementById('btn-start-camera');
const btnTakePhoto = document.getElementById('btn-take-photo');
const gallery = document.getElementById('photo-gallery');
const hiddenInputsContainer = document.getElementById('hidden-photo-inputs');
const counterBadge = document.getElementById('photo-counter');
const minAlert = document.getElementById('min-photo-alert');

let stream = null;
let capturedPhotos = [];

if (btnStartCamera) {
    btnStartCamera.addEventListener('click', async function() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'environment' },
                audio: false
            });
            video.srcObject = stream;
            video.style.display = 'inline-block';

            btnStartCamera.style.display = 'none';
            btnTakePhoto.style.display = 'inline-block';
        } catch (err) {
            alert("Gagal mengakses kamera. Pastikan browser diizinkan mengakses kamera HP/Web.");
            console.error(err);
        }
    });
}

if (btnTakePhoto) {
    btnTakePhoto.addEventListener('click', function () {
        if (capturedPhotos.length >= 3) {
            alert("Maksimal foto kompartemen adalah 3!");
            return;
        }

        const context = photoCanvas.getContext('2d');
        photoCanvas.width = video.videoWidth || 640;
        photoCanvas.height = video.videoHeight || 480;

        context.drawImage(video, 0, 0, photoCanvas.width, photoCanvas.height);
        const imageData = photoCanvas.toDataURL('image/jpeg', 0.8);

        capturedPhotos.push(imageData);
        renderPhotoGallery();
    });
}

function renderPhotoGallery() {
    gallery.innerHTML = '';
    hiddenInputsContainer.innerHTML = '';

    capturedPhotos.forEach((photoData, index) => {
        const col = document.createElement('div');
        col.className = 'col-4';
        col.innerHTML = `
            <div class="card h-100 shadow-sm border p-1 position-relative">
                <img src="${photoData}" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">
                <div class="mt-1">
                    <span class="badge bg-secondary w-100 mb-1" style="font-size: 0.7rem;">Kompartemen ${index + 1}</span>
                    <button type="button" class="btn btn-outline-danger btn-sm w-100 py-0" style="font-size: 0.75rem;" onclick="removePhoto(${index})">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
        `;
        gallery.appendChild(col);

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'foto_kompartemen[]';
        hiddenInput.value = photoData;
        hiddenInputsContainer.appendChild(hiddenInput);
    });

    counterBadge.innerText = `${capturedPhotos.length} / 3 Foto`;

    if (capturedPhotos.length >= 3) {
        btnTakePhoto.classList.add('disabled');
        btnTakePhoto.innerText = 'Maksimal 3 Foto';
    } else {
        btnTakePhoto.classList.remove('disabled');
        btnTakePhoto.innerHTML = '<i class="bi bi-camera-fill me-1"></i> Ambil Foto';
    }

    if (capturedPhotos.length >= 1) {
        minAlert.classList.replace('alert-warning', 'alert-success');
        minAlert.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Syarat minimal 1 foto kompartemen terpenuhi.';
    } else {
        minAlert.classList.replace('alert-success', 'alert-warning');
        minAlert.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Wajib mengambil <strong>minimal 1 foto kompartemen</strong>.';
    }
}

function removePhoto(index) {
    capturedPhotos.splice(index, 1);
    renderPhotoGallery();
}

function stopCameraStream() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
}

// ==========================================
// 3. SUBMIT FORM HANDLER
// ==========================================
const form = document.querySelector("form");
const submitBtn = document.getElementById("btn-submit");

if (form) {
    form.addEventListener("submit", function(e) {
        if (capturedPhotos.length < 1) {
            alert("Silakan ambil minimal 1 foto kompartemen terlebih dahulu!");
            e.preventDefault();
            return false;
        }

        if (typeof signaturePad !== 'undefined' && signaturePad.isEmpty()) {
            alert("Silakan isi tanda tangan AMT terlebih dahulu.");
            e.preventDefault();
            return false;
        }

        if (typeof signaturePad !== 'undefined' && !signaturePad.isEmpty()) {
            document.getElementById("tanda_tangan").value = signaturePad.toDataURL();
        }

        stopCameraStream();

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Menyimpan Data...
            `;
        }
    });

    form.addEventListener("reset", function() {
        capturedPhotos = [];
        renderPhotoGallery();
        if (typeof signaturePad !== 'undefined') {
            signaturePad.clear();
        }
    });
}
</script>
@endpush
@endsection
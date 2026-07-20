@extends('layouts.app')

@section('title', 'Pemeriksaan Baru')

@section('content')
<div class="container-fluid px-0">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Card Container Utama -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            
            <!-- Judul Form dengan Ikon -->
            <h5 class="card-title text-primary fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-card-heading fs-4"></i> DRY AND CLEAN
            </h5>

            <form method="POST" action="{{ route('pemeriksaan.store') }}">
                @csrf

                <!-- Nomor Polisi -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">
                        Nomor Polisi
                    </label>

                    <input
                        type="text"
                        name="nomor_polisi"
                        class="form-control"
                        placeholder="Contoh: R 1234 AB"
                        value="{{ old('nomor_polisi') }}"
                        required>
                </div>

                <!-- KOMPARTEMEN 1 -->
                <div class="card mb-3 shadow-sm border-0 bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-fuel-pump-fill me-1"></i> Kompartemen 1</h6>
                        
                        <!-- Dropdown Pilih Produk -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Produk</label>
                            <select name="produk_1" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Produk BBM --</option>
                                <option value="Pertalite">Pertalite</option>
                                <option value="Pertamax">Pertamax</option>
                                <option value="Pertamax Turbo">Pertamax Turbo</option>
                                <option value="Biosolar">Biosolar</option>
                                <option value="Dexlite">Dexlite</option>
                                <option value="Pertamina Dex">Pertamina Dex</option>
                            </select>
                        </div>

                        <!-- Pilihan Radio Free Water -->
                        <div>
                            <label class="form-label small fw-bold text-secondary d-block">Free Water</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="compartment_1" id="k1_no" value="Tidak Ada Air" checked>
                                <label class="form-check-label small" for="k1_no">Tidak Ada Air</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="compartment_1" id="k1_yes" value="Ada Air">
                                <label class="form-check-label small text-danger fw-bold" for="k1_yes">Ada Air</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOMPARTEMEN 2 -->
                <div class="card mb-3 shadow-sm border-0 bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-fuel-pump-fill me-1"></i> Kompartemen 2</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Produk</label>
                            <select name="produk_2" class="form-select">
                                <option value="" selected disabled>-- Pilih Produk BBM  --</option>
                                <option value="Pertalite">Pertalite</option>
                                <option value="Pertamax">Pertamax</option>
                                <option value="Pertamax Turbo">Pertamax Turbo</option>
                                <option value="Biosolar">Biosolar</option>
                                <option value="Dexlite">Dexlite</option>
                                <option value="Pertamina Dex">Pertamina Dex</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-secondary d-block">Free Water</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="compartment_2" id="k2_no" value="Tidak Ada Air" checked>
                                <label class="form-check-label small" for="k2_no">Tidak Ada Air</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="compartment_2" id="k2_yes" value="Ada Air">
                                <label class="form-check-label small text-danger fw-bold" for="k2_yes">Ada Air</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOMPARTEMEN 3 -->
                <div class="card mb-3 shadow-sm border-0 bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-fuel-pump-fill me-1"></i> Kompartemen 3</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Produk</label>
                            <select name="produk_3" class="form-select">
                                <option value="" selected disabled>-- Pilih Produk BBM  --</option>
                                <option value="Pertalite">Pertalite</option>
                                <option value="Pertamax">Pertamax</option>
                                <option value="Pertamax Turbo">Pertamax Turbo</option>
                                <option value="Biosolar">Biosolar</option>
                                <option value="Dexlite">Dexlite</option>
                                <option value="Pertamina Dex">Pertamina Dex</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-secondary d-block">Free Water</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="compartment_3" id="k3_no" value="Tidak Ada Air" checked>
                                <label class="form-check-label small" for="k3_no">Tidak Ada Air</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="compartment_3" id="k3_yes" value="Ada Air">
                                <label class="form-check-label small text-danger fw-bold" for="k3_yes">Ada Air</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Baris 3: Status & Nama AMT -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">Pilih status</option>
                            <option value="Layak Beroperasi">Layak Beroperasi</option>
                            <option value="Tidak Layak Beroperasi">Tidak Layak Beroperasi</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold text-secondary small">Nama AMT</label>
                        <input type="text" name="nama_amt" class="form-control" placeholder="Masukkan nama AMT" required>
                    </div>
                </div>

                <!-- Baris 4: Tanda Tangan Pad -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Tanda Tangan AMT</label>
                    <div class="position-relative border rounded-3 text-center bg-light" style="border-style: dashed !important; border-width: 2px !important; height: 220px;">
                        
                        <!-- Placeholder Teks Tengah -->
                        <div id="sig-placeholder" class="position-absolute top-50 start-50 translate-middle text-muted pointer-events-none" style="z-index: 1;">
                            <i class="bi bi-pencil fs-2 d-block mb-1"></i>
                            <span class="small">Silakan tanda tangan di area ini</span>
                        </div>

                        <canvas id="signature-pad" class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 5; cursor: crosshair;"></canvas>
                    </div>

                    <input type="hidden" name="tanda_tangan" id="tanda_tangan">
                    
                    <!-- Tombol Bersihkan Ttd -->
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <button type="button" class="btn btn-outline-danger btn-sm px-3" id="clear">
                            <i class="bi bi-trash3-fill me-1"></i> Hapus Tanda Tangan
                        </button>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <!-- Tombol Aksi Bawah Form -->
                <div class="d-flex justify-content-end gap-2">
                    <!-- Tambahkan id="clear" pada tombol reset -->
                    <button type="reset" id="clear" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-x-lg me-1"></i> Reset
                    </button>
                    
                    <!-- Tambahkan id="btn-submit" pada tombol submit -->
                    <button type="submit" id="btn-submit" class="btn btn-primary px-4 py-2 bg-gradient" style="background-color: #0b56a4;">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Pemeriksaan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
const canvas = document.getElementById('signature-pad');
const signaturePad = new SignaturePad(canvas);

function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);

    // Simpan data tanda tangan sementara sebelum canvas di-resize
    const data = signaturePad.toData();

    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext("2d").scale(ratio, ratio);

    signaturePad.clear(); // Bersihkan canvas secara internal
    signaturePad.fromData(data); // Kembalikan coretan tanda tangan yang sudah dibuat!
}

// Inisialisasi awal ukuran canvas
resizeCanvas();

// Deteksi resize layar tanpa menghapus coretan
window.addEventListener("resize", resizeCanvas);

// Handler Submit Form (Mencegah Double Submit + Validasi Tanda Tangan)
const form = document.querySelector("form");
const submitBtn = document.getElementById("btn-submit");

form.addEventListener("submit", function(e) {
    // 1. Cek apakah tanda tangan sudah diisi
    if (signaturePad.isEmpty()) {
        alert("Silakan isi tanda tangan terlebih dahulu.");
        e.preventDefault();
        return false;
    }

    // 2. Masukkan gambar Base64 tanda tangan ke input hidden
    document.getElementById("tanda_tangan").value = signaturePad.toDataURL();

    // 3. Matikan tombol simpan agar tidak bisa diklik berkali-kali
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Menyimpan Data...
        `;
    }
});

// Tombol hapus tanda tangan
document.getElementById("clear").addEventListener("click", function() {
    signaturePad.clear();
});
</script>
@endpush
@endsection
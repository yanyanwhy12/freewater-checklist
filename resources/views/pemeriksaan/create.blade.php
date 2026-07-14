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
                <i class="bi bi-card-heading fs-4"></i> PEMERIKSAAN FREE WATER
            </h5>

            <form method="POST" action="{{ route('pemeriksaan.store') }}">
                @csrf

                <!-- Baris 1: Tanggal, Jam, No Polisi -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Tanggal</label>
                        <div class="input-group">
                            <input type="text" class="form-control bg-light" value="{{ date('d/m/Y') }}" readonly>
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-calendar3"></i></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Jam Gate In</label>
                        <div class="input-group">
                            <input type="text" class="form-control bg-light" value="{{ date('H:i:s') }}" readonly>
                            <span class="input-group-text bg-light text-secondary"><i class="bi bi-clock"></i></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Nomor Polisi</label>
                        <input type="text" name="nomor_polisi" class="form-control" placeholder="Contoh: B 1234 XYZ" required>
                    </div>
                </div>

                <!-- Baris 2: Compartment 1, 2, 3 -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Compartment 1 (Liter)</label>
                        <select name="compartment_1" class="form-select" required>
                            <option value="">Pilih status air</option>
                            <option value="Ada Air">Ada Air</option>
                            <option value="Tidak Ada Air">Tidak Ada Air</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Compartment 2 (Liter)</label>
                        <select name="compartment_2" class="form-select" required>
                            <option value="">Pilih status air</option>
                            <option value="Ada Air">Ada Air</option>
                            <option value="Tidak Ada Air">Tidak Ada Air</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Compartment 3 (Liter)</label>
                        <select name="compartment_3" class="form-select" required>
                            <option value="">Pilih status air</option>
                            <option value="Ada Air">Ada Air</option>
                            <option value="Tidak Ada Air">Tidak Ada Air</option>
                        </select>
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
                    <button type="reset" class="btn btn-outline-secondary px-4 py-2"><i class="bi bi-x-lg me-1"></i> Reset</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 bg-gradient" style="background-color: #0b56a4;"><i class="bi bi-floppy-fill me-1"></i> Simpan Pemeriksaan</button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<!-- 1. Memuat Library Signature Pad Langsung dari CDN JSDelivr -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
    // Pastikan kode baru dieksekusi setelah semua elemen HTML selesai di-load oleh HP
    window.addEventListener('load', function() {
        const canvas = document.getElementById('signature-pad');
        const btnClear = document.getElementById('clear');
        const form = document.querySelector('form');
        const hiddenInput = document.getElementById('tanda_tangan');

        // Proteksi jika element tidak ditemukan agar tidak crash
        if (!canvas) {
            console.error("Elemen canvas #signature-pad tidak ditemukan!");
            return;
        }

        // 2. Inisialisasi Signature Pad Murni
        const signaturePad = new SignaturePad(canvas, {
            minWidth: 1.5,
            maxWidth: 4,
            penColor: 'rgb(0, 0, 0)',
            throttle: 0 // Membuat respon goresan jari di HP menjadi super instan
        });

        // 3. Fungsi Sakti Perbaikan Koordinat & Ukuran Layar HP
        function sesuaikanUkuranKanvas() {
            // Mengambil ukuran nyata pembungkus kanvas di layar HP
            const lebarKotak = canvas.offsetWidth;
            const tinggiKotak = canvas.offsetHeight;
            
            // Mengalikan dengan pixel ratio HP agar gambar tajam dan tidak meleset posisinya
            const rasio = Math.max(window.devicePixelRatio || 1, 1);
            
            canvas.width = lebarKotak * rasio;
            canvas.height = tinggiKotak * rasio;
            canvas.getContext("2d").scale(rasio, rasio);
            
            const aksiHapus = function(e) {
                e.preventDefault();
                e.stopPropagation();

                signaturePad.clear();
                hiddenInput.value = "";

                const placeholder = document.getElementById("sig-placeholder");
                if (placeholder) {
                    placeholder.style.display = "block";
                }
            };
        }

        // Jalankan penyesuaian ukuran di awal dan saat layar HP berputar (Landscape/Portrait)
        sesuaikanUkuranKanvas();
        window.addEventListener("resize", sesuaikanUkuranKanvas);
        window.addEventListener("orientationchange", sesuaikanUkuranKanvas);

        // 4. FUNGSI TOMBOL HAPUS (Kunci Utama untuk Mobile)
        if (btnClear) {
            // Gunakan gabungan click dan touchstart dengan proteksi full
            const aksiHapus = function(e) {
                e.preventDefault();
                e.stopPropagation();
                signaturePad.clear();
            };

            btnClear.addEventListener('click', aksiHapus);
            btnClear.addEventListener('touchstart', aksiHapus, { passive: false });
        }

        // 5. PROSES VALIDASI KIRIM FORM
        if (form) {
            form.addEventListener('submit', function(e) {
                if (signaturePad.isEmpty()) {
                    alert("Silakan isi tanda tangan terlebih dahulu!");
                    e.preventDefault();
                } else if (hiddenInput) {
                    // Masukkan hasil coretan tangan ke input hidden database
                    hiddenInput.value = signaturePad.toDataURL('image/png');
                }
            });
        }
    });
</script>
@endpush
@endsection
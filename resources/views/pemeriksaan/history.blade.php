@extends('layouts.app')

@section('title', 'Riwayat Pemeriksaan')

@section('content')

<h3 class="mb-4" style="font-size: 1.5rem; font-weight: 600;">Riwayat Pemeriksaan</h3>

<!-- Wrapper Utama Filter (Responsive untuk Desktop & Mobile) -->
<div class="row g-3 align-items-center mb-4">
    
    <!-- Bagian Kiri: Gabungan Filter Tanggal & Search Bar -->
    <div class="col-12 col-lg-8">
        <form method="GET" action="{{ route('history') }}" id="filter-form" class="row g-2 align-items-center">
            
            <!-- Input Tanggal -->
            <div class="col-5 col-sm-4 col-md-3">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white text-secondary"><i class="bi bi-calendar3"></i></span>
                    <input 
                        type="date" 
                        name="tanggal" 
                        id="filter-tanggal" 
                        value="{{ $tanggal }}" 
                        class="form-control"
                        style="font-size: 0.9rem;">
                </div>
            </div>

            <!-- Input Teks Pencarian -->
            <div class="col-7 col-sm-8 col-md-6">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white text-secondary border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        id="filter-search" 
                        class="form-control border-start-0 ps-0" 
                        placeholder="Cari Nopol atau AMT..."
                        value="{{ request('search') }}"
                        style="font-size: 0.9rem;">
                </div>
            </div>

        </form>
    </div>

    <!-- Bagian Kanan: Tombol Cetak Hari Ini -->
    <div class="col-12 col-lg-4 text-lg-end">
        <a 
            href="{{ route('history.pdf', ['tanggal' => $tanggal]) }}" 
            target="_blank" 
            class="btn btn-success btn-sm px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2 bg-gradient">
            <i class="bi bi-printer-fill"></i> Cetak Hari Ini
        </a>
    </div>

</div>

<!-- TAMBAHKAN PEMBUNGKUS INI: Agar tabel otomatis muncul dan bisa di-scroll di HP -->
<div class="table-responsive w-100 shadow-sm rounded border">
    <table class="table table-bordered table-striped align-middle mb-0" style="min-width: 800px; font-size: 0.9rem;">
        <thead class="table-dark">
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Nopol</th>
                <th>Status</th>
                <th>AMT</th>
                <th style="width: 140px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->jam_gate_in }}</td>
                <td class="fw-bold text-uppercase">{{ $item->nomor_polisi }}</td>
                <td>
                    <span class="badge {{ $item->status == 'Layak Beroperasi' ? 'bg-success' : 'bg-danger' }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td>{{ $item->nama_amt }}</td>
                <!-- GANTI MENJADI INI -->
                <td>
                    <span class="text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-lock-fill"></i> Read-Only
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-secondary">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i> Belum ada data pemeriksaan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Script untuk Auto-Submit Filter -->
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('filter-form');
        const inputTanggal = document.getElementById('filter-tanggal');
        const inputSearch = document.getElementById('filter-search');

        if (inputTanggal && form) {
            inputTanggal.addEventListener('change', function() {
                form.submit();
            });
        }

        if (inputSearch && form) {
            let typingTimer;
            const doneTypingInterval = 500;

            inputSearch.addEventListener('input', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function() {
                    form.submit();
                }, doneTypingInterval);
            });

            // Kembalikan fokus kursor ke ujung kata setelah auto-submit
            const searchVal = inputSearch.value;
            if (searchVal) {
                inputSearch.focus();
                inputSearch.setSelectionRange(searchVal.length, searchVal.length);
            }
        }
    });
</script>
@endpush

@endsection
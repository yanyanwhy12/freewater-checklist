@extends('layouts.app')

@section('content')
<div class="container-fluid px-2 px-md-4 py-3">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 border-bottom gap-3">
        <div>
            <h4 class="fw-bold text-primary mb-1">Riwayat Pemeriksaan (Admin)</h4>
            <p class="text-muted small mb-0">Kelola, verifikasi, dan lihat detail hasil pemeriksaan air kompartemen.</p>
        </div>
        <div>
            <a href="{{ route('history.pdf', ['tanggal' => request('tanggal', date('Y-m-d'))]) }}" class="btn btn-danger shadow-sm fw-bold w-100 w-md-auto" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF
            </a>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Card Filter & Search -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="{{ route('admin.history') }}" method="GET" id="filter-form" class="row g-2 align-items-center">
                
                <!-- Search Input -->
                <div class="col-12 col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Cari No. Polisi atau Nama AMT..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary fw-semibold px-3">Cari</button>
                    </div>
                </div>

                <!-- Date Filter Input -->
                <div class="col-12 col-md-4 ms-auto d-flex align-items-center gap-2">
                    <label class="fw-semibold text-secondary small text-nowrap mb-0">
                        <i class="bi bi-calendar-event me-1"></i> Tanggal:
                    </label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" 
                           value="{{ request('tanggal') }}" onchange="document.getElementById('filter-form').submit();">
                </div>

                <!-- Reset Button -->
                @if(request('tanggal') || request('search'))
                    <div class="col-12 col-md-auto">
                        <a href="{{ route('admin.history') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    </div>
                @endif

            </form>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3 text-center" style="width: 50px;">No</th>
                            <th>Tanggal / Jam</th>
                            <th>No. Polisi</th>
                            <th>Nama AMT</th>
                            <th class="text-center">Status Approval</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemeriksaans as $index => $item)
                        <tr>
                            <td class="ps-3 text-center fw-bold">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $item->tanggal }}</div>
                                <small class="text-muted">{{ $item->jam_gate_in }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border fs-6">{{ $item->nomor_polisi }}</span></td>
                            <td class="fw-semibold">{{ $item->nama_amt }}</td>
                            <td class="text-center">
                                @if($item->is_approved)
                                    <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2"><i class="bi bi-x-circle-fill me-1"></i> Belum Approved</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info text-white fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                    <i class="bi bi-eye-fill me-1"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Data pemeriksaan tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- CONTAINER MODAL DETAIL -->
@foreach($pemeriksaans as $item)
<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="detailModalLabel{{ $item->id }}">
                    <i class="bi bi-truck me-2"></i>Detail Pemeriksaan - {{ $item->nomor_polisi }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 text-start">
                
                <!-- Meta Information -->
                <div class="row g-3 mb-3 bg-light p-3 rounded border mx-0">
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Nomor Polisi</small>
                        <strong class="fs-6 text-primary">{{ $item->nomor_polisi }}</strong>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Nama AMT</small>
                        <strong class="fs-6 text-dark">{{ $item->nama_amt }}</strong>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Tanggal</small>
                        <strong class="fs-6 text-dark">{{ $item->tanggal }}</strong>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Jam Gate In</small>
                        <strong class="fs-6 text-dark">{{ $item->jam_gate_in }}</strong>
                    </div>
                </div>

                <!-- FOTO KOMPARTEMEN -->
                <h6 class="fw-bold mb-2 text-primary">
                    <i class="bi bi-camera-fill me-1"></i> Foto Kompartemen (Real-Time)
                </h6>
                
                @php
                    $fotoList = [];
                    if ($item->foto) {
                        $decoded = json_decode($item->foto, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $fotoList = $decoded;
                        } else {
                            $fotoList = [$item->foto];
                        }
                    } elseif ($item->foto_kompartemen_1) {
                        $fotoList[] = $item->foto_kompartemen_1;
                        if ($item->foto_kompartemen_2) $fotoList[] = $item->foto_kompartemen_2;
                        if ($item->foto_kompartemen_3) $fotoList[] = $item->foto_kompartemen_3;
                    }
                @endphp

                <div class="row g-2 mb-4 text-center">
                    @if(count($fotoList) > 0)
                        @foreach($fotoList as $fIndex => $fotoPath)
                            <div class="col-12 col-md-4">
                                <div class="p-2 border rounded bg-white shadow-sm h-100">
                                    <span class="badge bg-primary w-100 mb-2">Kompartemen {{ $fIndex + 1 }}</span>
                                    <div class="d-flex justify-content-center align-items-center bg-light rounded" style="height: 300px; overflow: hidden;">
                                        @if(str_starts_with($fotoPath, 'data:image'))
                                            <img src="{{ $fotoPath }}" class="img-fluid rounded" style="max-height: 300px; width: 100%; object-fit: cover;">
                                        @elseif(str_starts_with($fotoPath, 'uploads/'))
                                            <img src="{{ asset('storage/' . $fotoPath) }}" class="img-fluid rounded" style="max-height: 300px; width: 100%; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('storage/uploads/kompartemen/' . $fotoPath) }}" class="img-fluid rounded" style="max-height: 300px; width: 100%; object-fit: cover;">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0 py-2">
                                <i class="bi bi-info-circle me-1"></i> Tidak ada foto kompartemen tersimpan.
                            </div>
                        </div>
                    @endif
                </div>

                <hr class="my-3">

                <!-- DETAIL PRODUK & HASIL -->
                <h6 class="fw-bold mb-3 text-secondary">
                    <i class="bi bi-box-seam me-1"></i> Detail Produk & Hasil Inspeksi Water Free:
                </h6>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 25%;">Kompartemen</th>
                                <th style="width: 40%;">Nama Produk</th>
                                <th style="width: 35%;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Kompartemen 1 (Selalu Tampil) -->
                            <tr>
                                <td class="fw-bold text-primary">Kompartemen 1</td>
                                <td class="fw-semibold">{{ $item->produk_1 ?? $item->nama_produk ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $item->compartment_1 == 'Not Dry & Clean' ? 'bg-danger' : 'bg-success' }} px-3 py-1">
                                        {{ $item->compartment_1 ?? 'Belum Diperiksa' }}
                                    </span>
                                </td>
                            </tr>

                            <!-- Kompartemen 2 (Hanya Tampil Jika Produk/Status Diisi) -->
                            @if(($item->produk_2 && $item->produk_2 != '-') || ($item->compartment_2 && $item->compartment_2 != '-'))
                            <tr>
                                <td class="fw-bold text-primary">Kompartemen 2</td>
                                <td class="fw-semibold">{{ $item->produk_2 ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $item->compartment_2 == 'Not Dry & Clean' ? 'bg-danger' : 'bg-success' }} px-3 py-1">
                                        {{ $item->compartment_2 ?? 'Belum Diperiksa' }}
                                    </span>
                                </td>
                            </tr>
                            @endif

                            <!-- Kompartemen 3 (Hanya Tampil Jika Produk/Status Diisi) -->
                            @if(($item->produk_3 && $item->produk_3 != '-') || ($item->compartment_3 && $item->compartment_3 != '-'))
                            <tr>
                                <td class="fw-bold text-primary">Kompartemen 3</td>
                                <td class="fw-semibold">{{ $item->produk_3 ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $item->compartment_3 == 'Not Dry & Clean' ? 'bg-danger' : 'bg-success' }} px-3 py-1">
                                        {{ $item->compartment_3 ?? 'Belum Diperiksa' }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Status Kelayakan -->
                <div class="p-2 border rounded bg-light d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-semibold text-secondary">Status Kelayakan:</span>
                    <span class="badge {{ $item->status == 'Layak Beroperasi' ? 'bg-success' : 'bg-danger' }} fs-6">
                        {{ $item->status }}
                    </span>
                </div>

                <!-- Tanda Tangan -->
                <div class="row">
                    <div class="col-md-6 mx-auto">
                        <small class="text-muted fw-semibold d-block mb-2 text-center">
                            Tanda Tangan AMT (Verifikasi Digital)
                        </small>
                        <div class="border rounded shadow-sm bg-white d-flex justify-content-center align-items-center p-2" style="height:140px;">
                            @if($item->tanda_tangan)
                                <img src="{{ $item->tanda_tangan }}" class="img-fluid" style="max-height:120px; object-fit:contain;">
                            @else
                                <span class="text-muted small">Tidak ada tanda tangan</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light">
                @if(!$item->is_approved)
                    <form action="{{ route('admin.pemeriksaan.approve', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success fw-bold" onclick="return confirm('Apakah Anda yakin ingin menyetujui pemeriksaan ini?')">
                            <i class="bi bi-check-circle me-1"></i> Approve Sekarang
                        </button>
                    </form>
                @else
                    <button class="btn btn-outline-success fw-bold" disabled>
                        <i class="bi bi-check-all me-1"></i> Sudah Di-Approve
                    </button>
                @endif
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>
@endforeach
@endsection
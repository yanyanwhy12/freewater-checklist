@extends('layouts.app')

@section('content')
<div class="container-fluid px-2 px-md-4 py-3">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 border-bottom gap-3">
        <div>
            <h4 class="fw-bold text-primary mb-1">Riwayat Pemeriksaan (Admin)</h4>
            <p class="text-muted small mb-0">Kelola dan verifikasi data hasil pemeriksaan air kompartemen.</p>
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
            
            <!-- Input Search (Nopol / Nama AMT) -->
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

            <!-- Input Filter Tanggal (Auto-Submit saat dipilih) -->
            <div class="col-12 col-md-4 ms-auto d-flex align-items-center gap-2">
                <label class="fw-semibold text-secondary small text-nowrap mb-0">
                    <i class="bi bi-calendar-event me-1"></i> Tanggal:
                </label>
                <input type="date" name="tanggal" class="form-control form-control-sm" 
                       value="{{ request('tanggal') }}" onchange="document.getElementById('filter-form').submit();">
            </div>

            <!-- Tombol Reset Filter -->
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
                            <th class="text-center" style="width: 180px;">Aksi</th>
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
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Tombol Detail -->
                                    <button type="button" class="btn btn-sm btn-info text-white fw-semibold" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>

                                    <!-- Tombol Approve -->
                                    @if(!$item->is_approved)
                                        <form action="{{ route('admin.pemeriksaan.approve', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success fw-semibold" onclick="return confirm('Setujui pemeriksaan ini?')">
                                                <i class="bi bi-check-lg"></i> Approve
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- MODAL DETAIL FORM -->
                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title fw-bold">Detail Pemeriksaan - {{ $item->nomor_polisi }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-3 mb-3">
                                            <div class="col-6">
                                                <small class="text-muted d-block">Tanggal & Waktu Gate In</small>
                                                <strong class="fs-6">{{ $item->tanggal }} | {{ $item->jam_gate_in }}</strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Nama AMT</small>
                                                <strong class="fs-6">{{ $item->nama_amt }}</strong>
                                            </div>
                                        </div>

                                        <hr>

                                        <h6 class="fw-bold mb-3 text-secondary">Hasil Pemeriksaan Kompartemen:</h6>
                                        <div class="row text-center g-2 mb-4">
                                            <div class="col-4">
                                                <div class="p-3 border rounded bg-light">
                                                    <small class="fw-bold text-primary d-block mb-1">Kompartemen 1</small>
                                                    <div class="fw-bold text-dark mb-2">{{ $item->produk_1 ?? '-' }}</div>
                                                    <span class="badge {{ $item->compartment_1 == 'Ada Air' ? 'bg-danger' : 'bg-success' }} px-2 py-1">
                                                        {{ $item->compartment_1 }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="p-3 border rounded bg-light">
                                                    <small class="fw-bold text-primary d-block mb-1">Kompartemen 2</small>
                                                    <div class="fw-bold text-dark mb-2">{{ $item->produk_2 ?? '-' }}</div>
                                                    <span class="badge {{ $item->compartment_2 == 'Ada Air' ? 'bg-danger' : 'bg-success' }} px-2 py-1">
                                                        {{ $item->compartment_2 }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="p-3 border rounded bg-light">
                                                    <small class="fw-bold text-primary d-block mb-1">Kompartemen 3</small>
                                                    <div class="fw-bold text-dark mb-2">{{ $item->produk_3 ?? '-' }}</div>
                                                    <span class="badge {{ $item->compartment_3 == 'Ada Air' ? 'bg-danger' : 'bg-success' }} px-2 py-1">
                                                        {{ $item->compartment_3 }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-center pt-2">
                                            <small class="text-muted d-block mb-2 fw-semibold">Tanda Tangan AMT:</small>
                                            @if($item->tanda_tangan)
                                                <img src="{{ $item->tanda_tangan }}" alt="Tanda Tangan" style="max-height: 120px;" class="border rounded p-2 bg-white shadow-sm">
                                            @else
                                                <span class="text-muted small italic">Tidak ada tanda tangan</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        @if(!$item->is_approved)
                                            <form action="{{ route('admin.pemeriksaan.approve', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success fw-bold">
                                                    <i class="bi bi-check-circle me-1"></i> Approve Sekarang
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-outline-success fw-bold" disabled>
                                                <i class="bi bi-check-all"></i> Sudah Di-Approve
                                            </button>
                                        @endif
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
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
@endsection
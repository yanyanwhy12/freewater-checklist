@extends('layouts.app')

@section('title', 'Panel Admin - Riwayat')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<h3 class="mb-4 text-primary" style="font-weight: 600;"><i class="bi bi-shield-lock-fill"></i> Riwayat Pemeriksaan (Mode Admin)</h3>

<!-- Filter & Search Bar -->
<div class="row g-3 align-items-center mb-4">
    <div class="col-12 col-lg-8">
        <form method="GET" action="{{ route('admin.history') }}" id="filter-form" class="row g-2 align-items-center">
            <div class="col-5 col-sm-4 col-md-3">
                <input type="date" name="tanggal" id="filter-tanggal" value="{{ $tanggal }}" class="form-control">
            </div>
            <div class="col-7 col-sm-8 col-md-6">
                <input type="text" name="search" id="filter-search" class="form-control" placeholder="Cari Nopol atau AMT..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="col-12 col-lg-4 text-lg-end">
        <a href="{{ route('history.pdf', ['tanggal' => $tanggal]) }}" target="_blank" class="btn btn-success btn-sm px-3 py-2 shadow-sm">
            <i class="bi bi-printer-fill"></i> Cetak Hari Ini
        </a>
    </div>
</div>

<!-- Tabel Data Utama dengan Aksi Lengkap -->
<div class="table-responsive w-100 shadow-sm rounded border">
    <table class="table table-bordered table-striped align-middle mb-0" style="min-width: 900px; font-size: 0.9rem;">
        <thead class="table-dark">
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Nopol</th>
                <th>Status</th>
                <th>AMT</th>
                <th style="width: 160px;">Aksi Admin</th>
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
                <td>
                    <div class="d-flex gap-1">  
                        <!-- Tombol Hapus dengan Form Proteksi -->
                        <form action="{{ route('pemeriksaan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm px-2 py-1" style="font-size: 0.8rem;">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-secondary">Belum ada data pemeriksaan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    document.getElementById('filter-tanggal').addEventListener('change', function() { document.getElementById('filter-form').submit(); });
    // Script auto submit pencarian bisa ditaruh di sini jika diperlukan seperti sebelumnya
</script>
@endpush
@endsection
<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PemeriksaanController extends Controller
{
    public function create()
    {
        return view('pemeriksaan.create');
    }

    public function store(Request $request)
{
    // 1. Validasi data
    $request->validate([
        'nomor_polisi' => 'required',
        'nama_amt'     => 'required',
        'status'       => 'required',
        'tanda_tangan' => 'required', 
    ]);

    try {
        // 2. Simpan ke Database (Dibungkus di dalam try)
        Pemeriksaan::create([
            'tanggal'       => date('Y-m-d'), 
            'nomor_polisi'  => $request->nomor_polisi,
            'jam_gate_in'   => date('H:i:s'), 
            'compartment_1' => $request->compartment_1 ?? 'Tidak Ada Air',
            'compartment_2' => $request->compartment_2 ?? 'Tidak Ada Air',
            'compartment_3' => $request->compartment_3 ?? 'Tidak Ada Air',
            'status'        => $request->status,
            'nama_amt'      => $request->nama_amt,
            'tanda_tangan'  => $request->tanda_tangan, 
        ]);

        // 3. Kembalikan ke halaman riwayat jika sukses
        return redirect()->route('history')->with('success', 'Data pemeriksaan berhasil ditambahkan!');

    } catch (\Exception $e) {
        // 4. Tangkap error jika database menolak datanya
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}

    public function history(Request $request)
    {
        // 1. Ambil input tanggal dari request. Jika kosong (pertama kali buka), gunakan tanggal hari ini
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $search = $request->get('search');

        // 2. Filter query dasar berdasarkan tanggal yang dipilih
        $query = Pemeriksaan::whereDate('tanggal', $tanggal);

        // 3. Gabungkan filter text search jika kolom pencarian diisi oleh user
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_polisi', 'LIKE', "%{$search}%")
                  ->orWhere('nama_amt', 'LIKE', "%{$search}%");
            });
        }

        // 4. Urutkan berdasarkan jam masuk paling baru agar data terupdate berada di atas
        $data = $query->orderBy('jam_gate_in', 'desc')->get();

        // 5. Kembalikan ke view dengan membawa data dan tanggal yang sedang aktif terfilter
        return view('pemeriksaan.history', compact('data', 'tanggal'));
    }

    public function pdf(Request $request)
{
    $tanggal = $request->get('tanggal', date('Y-m-d'));

    // Ambil data diurutkan dari jam masuk terlama ke terbaru (biar urutan nomornya pas dari pagi)
    $dataRaw = Pemeriksaan::whereDate('tanggal', $tanggal)
        ->orderBy('jam_gate_in', 'asc')
        ->get();

    // Pecah data menjadi kelompok-kelompok kecil. Maksimal 10 data per halaman.
    $dataChunks = array_chunk($dataRaw->all(), 10);

    $pdf = Pdf::loadView('pdf.laporan', [
        'dataChunks' => $dataChunks,
        'tanggal'    => \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')
    ]);

    // Set ukuran kertas A4 dengan orientasi LANDSCAPE
    $pdf->setPaper('a4', 'landscape');

    return $pdf->stream('Berita-Acara-FreeWater-' . $tanggal . '.pdf');
}
    // Menampilkan halaman riwayat khusus admin
public function adminHistory(Request $request)
{
    $tanggal = $request->get('tanggal', date('Y-m-d'));
    $search = $request->get('search');

    $query = Pemeriksaan::whereDate('tanggal', $tanggal);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('nomor_polisi', 'like', "%{$search}%")
              ->orWhere('nama_amt', 'like', "%{$search}%");
        });
    }

    $data = $query->orderBy('jam_gate_in', 'desc')->get();

    return view('pemeriksaan.admin_history', compact('data', 'tanggal'));
}

// Menghapus data pemeriksaan
public function destroy($id)
{
    $pemeriksaan = Pemeriksaan::findOrFail($id);
    $pemeriksaan->delete();

    return redirect()->route('admin.history')->with('success', 'Data berhasil dihapus!');
}
}
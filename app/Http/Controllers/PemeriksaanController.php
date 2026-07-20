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
        'nomor_polisi' => 'required|max:20',
        'produk_1' => 'required',
        'compartment_1' => 'required',
        'status' => 'required',
        'nama_amt' => 'required',
        'tanda_tangan' => 'required',
    ]);

    try {
        Pemeriksaan::create([
            'tanggal'       => now()->toDateString(),
            'jam_gate_in'   => now()->format('H:i:s'),
            'nomor_polisi'  => strtoupper($request->nomor_polisi),

            'produk_1'      => $request->produk_1,
            'compartment_1' => $request->compartment_1,

            'produk_2'      => $request->produk_2,
            'compartment_2' => $request->compartment_2,

            'produk_3'      => $request->produk_3,
            'compartment_3' => $request->compartment_3,

            'status'        => $request->status,
            'nama_amt'      => strtoupper($request->nama_amt),
            'tanda_tangan'  => $request->tanda_tangan,
        ]);
        return redirect()->route('history')
            ->with('success', 'Data pemeriksaan berhasil ditambahkan!');

    } catch (\Exception $e) {

        dd($e->getMessage());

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


// Menghapus data pemeriksaan
public function destroy($id)
{
    $pemeriksaan = Pemeriksaan::findOrFail($id);
    $pemeriksaan->delete();

    return redirect()->route('admin.history')->with('success', 'Data berhasil dihapus!');
}

public function approve($id)
{
    $pemeriksaan = Pemeriksaan::findOrFail($id);
    $pemeriksaan->update([
        'is_approved' => true
    ]);

    return redirect()->back()->with('success', 'Pemeriksaan berhasil di-approve!');
}

public function adminHistory(Request $request)
{
    $query = Pemeriksaan::query();

    // 1. Filter Tanggal
    if ($request->filled('tanggal')) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    // 2. Search Nopol atau Nama AMT
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nomor_polisi', 'LIKE', "%{$search}%")
              ->orWhere('nama_amt', 'LIKE', "%{$search}%");
        });
    }

    $pemeriksaans = $query->latest()->get();

    return view('pemeriksaan.admin_history', compact('pemeriksaans'));
}
}
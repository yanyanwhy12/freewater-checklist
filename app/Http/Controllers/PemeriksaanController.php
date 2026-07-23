<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class PemeriksaanController extends Controller
{
    public function create()
    {
        return view('pemeriksaan.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nomor_polisi'      => 'required|string',
            'nama_amt'          => 'required|string',
            'status'            => 'required|string',
            'tanda_tangan'      => 'required|string',
            'foto_kompartemen'  => 'required|array|min:2|max:3',
        ], [
            'foto_kompartemen.required' => 'Foto kompartemen wajib diambil.',
            'foto_kompartemen.min'      => 'Wajib mengambil minimal 2 foto kompartemen.',
            'foto_kompartemen.max'      => 'Maksimal foto kompartemen adalah 3.',
        ]);

        // 2. Olah Array Base64 Foto dari JS Kamera menjadi File Fisik
        $uploadedPhotoPaths = [];

        if ($request->has('foto_kompartemen')) {
            foreach ($request->foto_kompartemen as $index => $base64Image) {
                if ($base64Image) {
                    $imageParts = explode(";base64,", $base64Image);
                    $imageTypeAux = explode("image/", $imageParts[0]);
                    $imageType = $imageTypeAux[1] ?? 'jpg';
                    $imageDecoded = base64_decode($imageParts[1]);

                    $fileName = 'kompartemen_' . ($index + 1) . '_' . time() . '_' . Str::random(5) . '.' . $imageType;
                    $path = 'uploads/kompartemen/' . $fileName;

                    Storage::disk('public')->put($path, $imageDecoded);

                    $uploadedPhotoPaths[] = $path;
                }
            }
        }

        // 3. Simpan Data Pemeriksaan
        Pemeriksaan::create([
            'tanggal'            => now()->toDateString(),
            'jam_gate_in'        => now()->format('H:i:s'),
            'nomor_polisi'       => strtoupper($request->nomor_polisi),

            'nama_produk'        => $request->produk_1 ?? '-',
            'produk_1'           => $request->produk_1,
            'compartment_1'      => $request->compartment_1,
            'foto_kompartemen_1' => $uploadedPhotoPaths[0] ?? null,

            'produk_2'           => $request->produk_2,
            'compartment_2'      => $request->compartment_2,
            'foto_kompartemen_2' => $uploadedPhotoPaths[1] ?? null,

            'produk_3'           => $request->produk_3,
            'compartment_3'      => $request->compartment_3,
            'foto_kompartemen_3' => $uploadedPhotoPaths[2] ?? null,

            'status'             => $request->status,
            'nama_amt'           => strtoupper($request->nama_amt),
            'tanda_tangan'       => $request->tanda_tangan,
            
            'foto'               => json_encode($uploadedPhotoPaths),
        ]);

        return redirect()
            ->route('history')
            ->with('success', 'Data pemeriksaan berhasil ditambahkan!');
    }

    public function history(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $search = $request->get('search');

        $query = Pemeriksaan::whereDate('tanggal', $tanggal);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_polisi', 'LIKE', "%{$search}%")
                  ->orWhere('nama_amt', 'LIKE', "%{$search}%");
            });
        }

        $data = $query->orderBy('jam_gate_in', 'desc')->get();

        return view('pemeriksaan.history', compact('data', 'tanggal'));
    }

    // METHOD adminHistory CUKUP DITULIS 1 KALI SAJA DI SINI:
    public function adminHistory(Request $request)
    {
        $tanggal = $request->get('tanggal');
        $search = $request->get('search');

        $query = Pemeriksaan::query();

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_polisi', 'LIKE', "%{$search}%")
                  ->orWhere('nama_amt', 'LIKE', "%{$search}%");
            });
        }

        $pemeriksaans = $query->orderBy('created_at', 'desc')->get();

        return view('pemeriksaan.admin_history', compact('pemeriksaans'));
    }

    public function pdf(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));

        $dataRaw = Pemeriksaan::whereDate('tanggal', $tanggal)
            ->orderBy('jam_gate_in', 'asc')
            ->get();

        $dataChunks = array_chunk($dataRaw->all(), 10);

        $pdf = Pdf::loadView('pdf.laporan', [
            'dataChunks' => $dataChunks,
            'tanggal'    => \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Berita-Acara-FreeWater-' . $tanggal . '.pdf');
    }

    public function destroy($id)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);

        $fotos = is_array($pemeriksaan->foto) ? $pemeriksaan->foto : json_decode($pemeriksaan->foto, true);
        if ($fotos) {
            foreach ($fotos as $path) {
                Storage::disk('public')->delete($path);
            }
        }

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
}
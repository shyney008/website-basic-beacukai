<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    // Menampilkan daftar tamu dan statistik kunjungan
    public function index(Request $request)
    {
        // Statistik kunjungan hari ini
        $totalHariIni = Tamu::whereDate('created_at', today())->count();

        $totalMenunggu = Tamu::whereDate('created_at', today())
            ->where('status', 'Menunggu')
            ->count();

        $totalDilayani = Tamu::whereDate('created_at', today())
            ->where('status', 'Dilayani')
            ->count();

        $totalSelesai = Tamu::whereDate('created_at', today())
            ->where('status', 'Selesai')
            ->count();

        // Query daftar tamu hari ini
        $query = Tamu::whereDate('created_at', today());

        // Pencarian berdasarkan nama atau instansi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Menampilkan 10 data per halaman
        $tamus = $query->latest()->paginate(10)->withQueryString();

        return view('tamu.index', compact(
            'tamus',
            'totalHariIni',
            'totalMenunggu',
            'totalDilayani',
            'totalSelesai'
        ));
    }

    // Menyimpan data tamu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'seksi_tujuan' => 'required|string|max:255',
        ]);

        Tamu::create($validated);

        return redirect()->route('tamu.index')->with(
            'success',
            'Data tamu berhasil disimpan.'
        );
    }

    // Mengubah status kunjungan
    public function updateStatus(Request $request, Tamu $tamu)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Dilayani,Selesai',
        ]);

        $tamu->update($validated);

        return redirect()->back()->with(
            'success',
            'Status kunjungan berhasil diperbarui.'
        );
    }

    // Menghapus data tamu
    public function destroy(Tamu $tamu)
    {
        $tamu->delete();

        return redirect()->route('tamu.index')->with(
            'success',
            'Data tamu berhasil dihapus.'
        );
    }

    public function edit(Tamu $tamu)
    {
        return view('tamu.edit', compact('tamu'));
    }

    public function update(Request $request, Tamu $tamu)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'seksi_tujuan' => 'required|string|max:255',
            'status' => 'required|in:Menunggu,Dilayani,Selesai',
        ]);
        $tamu->update($validated);

        return redirect()->route('tamu.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }
}

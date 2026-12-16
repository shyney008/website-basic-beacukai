<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    // Menampilkan daftar tamu hari ini
    public function index(Request $request)
    {
        $query = Tamu::whereDate('created_at', today());

        // Pencarian data tamu
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%");
            });
        }

        // Menampilkan data terbaru, 10 data per halaman
        $tamus = $query->latest()->paginate(10)->withQueryString();

        return view('tamu.index', compact('tamus'));
    }

    // Menyimpan data tamu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'seksi_tujuan' => 'required|string|max:255',
        ]);

        Tamu::create($validated);

        return redirect()->back()->with(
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

        return redirect()->back()->with(
            'success',
            'Data tamu berhasil dihapus.'
        );
    }
}

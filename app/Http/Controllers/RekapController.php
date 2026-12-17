<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $query = Tamu::query();

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }
        if ($request->filled('seksi_tujuan')) {
            $query->where('seksi_tujuan', $request->seksi_tujuan);
        }

        $tamus = (clone $query)->latest()->get();
        $totalKunjungan = $tamus->count();
        $totalMenunggu = $tamus->where('status', 'Menunggu')->count();
        $totalDilayani = $tamus->where('status', 'Dilayani')->count();
        $totalSelesai = $tamus->where('status', 'Selesai')->count();

        // Rekap jumlah per Seksi Tujuan
        $rekapPerSeksi = (clone $query)
            ->select('seksi_tujuan', DB::raw('count(*) as total'))
            ->groupBy('seksi_tujuan')
            ->orderByDesc('total')
            ->get();

        // Daftar pilihan seksi untuk dropdown filter
        $daftarSeksi = Tamu::select('seksi_tujuan')
            ->whereNotNull('seksi_tujuan')
            ->distinct()
            ->pluck('seksi_tujuan');

        return view('tamu.rekap', compact(
            'tamus',
            'totalKunjungan',
            'totalMenunggu',
            'totalDilayani',
            'totalSelesai',
            'rekapPerSeksi',
            'daftarSeksi'
        ));
    }
}
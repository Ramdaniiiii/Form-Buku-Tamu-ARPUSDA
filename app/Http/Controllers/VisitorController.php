<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitorController extends Controller
{
    // Menampilkan Form Buku Tamu untuk Pengunjung
    public function index()
    {
        return view('visitor.index');
    }

    // Menyimpan Data Pengunjung
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'institution' => 'required|string|max:100',
            'purpose' => 'required|string',
        ]);

        Visitor::create($request->all());

        return redirect()->back()->with('success', 'Terima kasih! Kehadiran Anda berhasil dicatat secara digital.');
    }

    // Menampilkan Dashboard Analisis Kunjungan untuk Admin
    public function dashboard()
    {
        // Hitung statistik ringkas
        $today = Visitor::whereDate('created_at', today())->count();
        $thisMonth = Visitor::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();
        
        // Cari tujuan kunjungan terbanyak
        $favoritePurpose = Visitor::select('purpose', DB::raw('count(*) as total'))
                            ->groupBy('purpose')
                            ->orderByDesc('total')
                            ->first();
        $topPurpose = $favoritePurpose ? $favoritePurpose->purpose : 'Belum Ada Data';

        // Logika 7 Hari Terakhir yang Solid (mengisi nilai 0 untuk hari tanpa pengunjung)
        $days = [];
        $counts = [];
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $formattedDate = $date->format('Y-m-d');
            
            // Ambil jumlah pengunjung pada tanggal tersebut
            $count = Visitor::whereDate('created_at', $formattedDate)->count();
            
            // Format nama hari dalam Bahasa Indonesia
            $days[] = $dayNames[$date->dayOfWeek] . ' (' . $date->format('d/m') . ')';
            $counts[] = $count;
        }

        return view('admin.dashboard', compact('today', 'thisMonth', 'topPurpose', 'days', 'counts'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\BahanBaku;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah seluruh meja
        $jumlahMeja = Meja::count();

        // Menghitung meja berdasarkan status
        $mejaTersedia = Meja::where('status', 'tersedia')->count();

        $mejaTerisi = Meja::where('status', 'terisi')->count();

        $jumlahReservasi = Meja::where('status', 'reservasi')->count();

        // Menghitung data bahan baku
        $totalBahanBaku = BahanBaku::count();
        $totalStokBahanBaku = BahanBaku::sum('jumlah');

        return view('dashboard.index', compact(
            'jumlahMeja',
            'mejaTersedia',
            'mejaTerisi',
            'jumlahReservasi',
            'totalBahanBaku',
            'totalStokBahanBaku'
        ));
    }
}
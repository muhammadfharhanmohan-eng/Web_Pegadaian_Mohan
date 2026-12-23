<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPelanggan = Pelanggan::count();
        $totalLayanan = Layanan::count();
        $totalPinjamanAktif = Transaksi::where('status', 'aktif')->sum('pinjaman_pokok');
        $totalJatuhTempo = Transaksi::where('status', 'jatuh_tempo')->count();
        $recentTransaksis = Transaksi::with(['pelanggan', 'layanan'])
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'totalPelanggan',
            'totalLayanan',
            'totalPinjamanAktif',
            'totalJatuhTempo',
            'recentTransaksis'
        ));
    }
}

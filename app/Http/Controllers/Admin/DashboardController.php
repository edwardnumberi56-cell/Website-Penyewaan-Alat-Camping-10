<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat          = Alat::count();
        $totalStok          = Alat::sum('stok');
        $totalPenyewa       = User::where('role', 'user')->count();
        $perluVerifikasi    = Transaksi::where('status', 'Menunggu Verifikasi')->count();
        $sedangDisewa       = Transaksi::where('status', 'Sedang Disewa')->count();
        $totalPendapatan    = Transaksi::whereIn('status', ['Sedang Disewa', 'Selesai'])
                                ->selectRaw('SUM(total_harga + denda) as total')
                                ->value('total') ?? 0;

        $transaksiTerbaru   = Transaksi::with(['user', 'alat'])
                                ->latest()
                                ->take(5)
                                ->get();

        return view('admin.dashboard', compact(
            'totalAlat',
            'totalStok',
            'totalPenyewa',
            'perluVerifikasi',
            'sedangDisewa',
            'totalPendapatan',
            'transaksiTerbaru'
        ));
    }
}
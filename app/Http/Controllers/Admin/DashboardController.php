<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\TransaksiRental;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMobil = Mobil::query()->count();
        $totalTersedia = Mobil::query()->where('status', 'Tersedia')->count();
        $totalDisewa = Mobil::query()->where('status', 'Disewa')->count();
        $totalPending = TransaksiRental::query()->where('status', 'Menunggu Konfirmasi')->count();
        $totalTerlambat = TransaksiRental::query()
            ->where('status', 'Berjalan')
            ->whereDate('tanggal_kembali', '<', now()->toDateString())
            ->count();

        return view('admin.dashboard', compact(
            'totalMobil',
            'totalTersedia',
            'totalDisewa',
            'totalPending',
            'totalTerlambat'
        ));
    }
}

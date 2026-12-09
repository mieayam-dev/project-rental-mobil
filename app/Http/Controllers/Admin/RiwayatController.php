<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransaksiRental;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $riwayatList = TransaksiRental::query()
            ->with(['mobil', 'pelanggan'])
            ->when($cari !== '', function ($query) use ($cari) {
                $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

                $query->where(function ($q) use ($cari, $operator) {
                    $q->where('kode_rental', $operator, "%{$cari}%")
                        ->orWhere('status', $operator, "%{$cari}%")
                        ->orWhere('metode_pembayaran', $operator, "%{$cari}%")
                        ->orWhereHas('mobil', fn ($mq) => $mq->where('nama_mobil', $operator, "%{$cari}%"))
                        ->orWhereHas('pelanggan', fn ($pq) => $pq->where('nama_pelanggan', $operator, "%{$cari}%"));
                });
            })
            ->orderByDesc('id_rental')
            ->get();

        return view('admin.riwayat.index', compact('riwayatList', 'cari'));
    }
}

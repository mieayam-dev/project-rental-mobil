<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MobilController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $mobil = Mobil::query()
            ->cari($cari)
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->orderBy('nama_mobil')
            ->get();

        $kategoriList = config('rental.kategori_katalog', ['', 'MPV', 'SUV', 'Hatchback', 'Sedan', 'Luxury', 'City Car']);

        return view('pelanggan.mobil', compact('mobil', 'cari', 'kategoriList'));
    }
}

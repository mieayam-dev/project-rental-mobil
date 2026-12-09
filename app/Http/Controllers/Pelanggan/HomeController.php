<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $mobil = Mobil::query()
            ->tersedia()
            ->orderByDesc('id_mobil')
            ->get();

        $mobilSelect = $mobil->sortBy('nama_mobil')->values();

        $kategoriChips = $mobil
            ->pluck('jenis')
            ->filter()
            ->unique()
            ->values();

        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        $heroPath = public_path('assets/mobil/brio.png');
        $previewPath = public_path('assets/mobil/avanza.png');

        $heroImg = asset('assets/mobil/brio.png') . '?v=' . (@filemtime($heroPath) ?: 1);
        $defaultPreviewImg = asset('assets/mobil/avanza.png') . '?v=' . (@filemtime($previewPath) ?: 1);

        return view('pelanggan.beranda', compact(
            'mobil',
            'mobilSelect',
            'kategoriChips',
            'today',
            'tomorrow',
            'heroImg',
            'defaultPreviewImg'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MobilController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $mobilList = Mobil::query()
            ->cari($cari)
            ->orderByDesc('id_mobil')
            ->get();

        return view('admin.mobil.index', compact('mobilList', 'cari'));
    }

    public function create(): View
    {
        $jenisList = config('rental.jenis_mobil', []);

        return view('admin.mobil.create', compact('jenisList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_mobil' => strtoupper(trim((string) $request->input('kode_mobil'))),
            'no_plat' => strtoupper(preg_replace('/\s+/', ' ', trim((string) $request->input('no_plat'))) ?? ''),
        ]);

        $validated = $request->validate([
            'kode_mobil' => ['required', 'string', 'max:20', 'unique:mobil,kode_mobil'],
            'nama_mobil' => ['required', 'string', 'max:100'],
            'no_plat' => ['required', 'string', 'max:20', 'unique:mobil,no_plat'],
            'jenis' => ['required', 'string', 'max:50'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['Tersedia', 'Disewa'])],
        ], [
            'kode_mobil.unique' => 'Kode mobil sudah digunakan.',
            'no_plat.unique' => 'Nomor plat sudah terdaftar.',
        ]);

        Mobil::create([
            'kode_mobil' => trim($validated['kode_mobil']),
            'nama_mobil' => trim($validated['nama_mobil']),
            'no_plat' => trim($validated['no_plat']),
            'jenis' => trim($validated['jenis']),
            'harga_sewa' => (float) $validated['harga_sewa'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function edit(Mobil $mobil): View
    {
        $jenisList = config('rental.jenis_mobil', []);
        if (! in_array($mobil->jenis, $jenisList, true)) {
            $jenisList[] = $mobil->jenis;
        }

        return view('admin.mobil.edit', compact('mobil', 'jenisList'));
    }

    public function update(Request $request, Mobil $mobil): RedirectResponse
    {
        $request->merge([
            'kode_mobil' => strtoupper(trim((string) $request->input('kode_mobil'))),
            'no_plat' => strtoupper(preg_replace('/\s+/', ' ', trim((string) $request->input('no_plat'))) ?? ''),
        ]);

        $validated = $request->validate([
            'kode_mobil' => ['required', 'string', 'max:20', Rule::unique('mobil', 'kode_mobil')->ignore($mobil->id_mobil, 'id_mobil')],
            'nama_mobil' => ['required', 'string', 'max:100'],
            'no_plat' => ['required', 'string', 'max:20', Rule::unique('mobil', 'no_plat')->ignore($mobil->id_mobil, 'id_mobil')],
            'jenis' => ['required', 'string', 'max:50'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['Tersedia', 'Disewa'])],
        ], [
            'kode_mobil.unique' => 'Kode mobil sudah digunakan.',
            'no_plat.unique' => 'Nomor plat sudah terdaftar.',
        ]);

        $mobil->update([
            'kode_mobil' => trim($validated['kode_mobil']),
            'nama_mobil' => trim($validated['nama_mobil']),
            'no_plat' => trim($validated['no_plat']),
            'jenis' => trim($validated['jenis']),
            'harga_sewa' => (float) $validated['harga_sewa'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil): RedirectResponse
    {
        if ($mobil->transaksi()->exists()) {
            return redirect()
                ->route('admin.mobil.index')
                ->with('error', 'Data tidak dapat dihapus karena mobil masih digunakan dalam transaksi rental.');
        }

        $mobil->delete();

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Data mobil berhasil dihapus.');
    }
}

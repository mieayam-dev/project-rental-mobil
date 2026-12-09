<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $pelangganList = Pelanggan::query()
            ->cari($cari)
            ->orderByDesc('id_pelanggan')
            ->get();

        return view('admin.pelanggan.index', compact('pelangganList', 'cari'));
    }

    public function create(): View
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_pelanggan' => strtoupper(trim((string) $request->input('kode_pelanggan'))),
            'no_telepon' => trim((string) $request->input('no_telepon')),
            'no_ktp' => trim((string) $request->input('no_ktp')),
        ]);

        $validated = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:20', 'unique:pelanggan,kode_pelanggan'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:25', 'unique:pelanggan,no_telepon'],
            'alamat' => ['required', 'string'],
            'no_ktp' => ['required', 'string', 'max:30', 'unique:pelanggan,no_ktp'],
        ], [
            'kode_pelanggan.unique' => 'Kode pelanggan sudah digunakan.',
            'no_telepon.unique' => 'Nomor telepon sudah digunakan.',
            'no_ktp.unique' => 'Nomor KTP sudah digunakan.',
        ]);

        Pelanggan::create([
            'kode_pelanggan' => trim($validated['kode_pelanggan']),
            'nama_pelanggan' => trim($validated['nama_pelanggan']),
            'no_telepon' => trim($validated['no_telepon']),
            'alamat' => trim($validated['alamat']),
            'no_ktp' => trim($validated['no_ktp']),
        ]);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $request->merge([
            'kode_pelanggan' => strtoupper(trim((string) $request->input('kode_pelanggan'))),
            'no_telepon' => trim((string) $request->input('no_telepon')),
            'no_ktp' => trim((string) $request->input('no_ktp')),
        ]);

        $validated = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:20', Rule::unique('pelanggan', 'kode_pelanggan')->ignore($pelanggan->id_pelanggan, 'id_pelanggan')],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:25', Rule::unique('pelanggan', 'no_telepon')->ignore($pelanggan->id_pelanggan, 'id_pelanggan')],
            'alamat' => ['required', 'string'],
            'no_ktp' => ['required', 'string', 'max:30', Rule::unique('pelanggan', 'no_ktp')->ignore($pelanggan->id_pelanggan, 'id_pelanggan')],
        ], [
            'kode_pelanggan.unique' => 'Kode pelanggan sudah digunakan.',
            'no_telepon.unique' => 'Nomor telepon sudah digunakan.',
            'no_ktp.unique' => 'Nomor KTP sudah digunakan.',
        ]);

        $pelanggan->update([
            'kode_pelanggan' => trim($validated['kode_pelanggan']),
            'nama_pelanggan' => trim($validated['nama_pelanggan']),
            'no_telepon' => trim($validated['no_telepon']),
            'alamat' => trim($validated['alamat']),
            'no_ktp' => trim($validated['no_ktp']),
        ]);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        if ($pelanggan->transaksi()->exists()) {
            return redirect()
                ->route('admin.pelanggan.index')
                ->with('error', 'Pelanggan tidak bisa dihapus karena masih memiliki transaksi rental.');
        }

        $pelanggan->delete();

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}

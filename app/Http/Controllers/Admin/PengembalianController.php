<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengembalianMobil;
use App\Models\TransaksiRental;
use App\Services\RentalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class PengembalianController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $pengembalianList = PengembalianMobil::query()
            ->with(['transaksi.mobil', 'transaksi.pelanggan'])
            ->when($cari !== '', function ($query) use ($cari) {
                $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

                $query->whereHas('transaksi', function ($q) use ($cari, $operator) {
                    $q->where('kode_rental', $operator, "%{$cari}%")
                        ->orWhereHas('mobil', fn ($mq) => $mq->where('nama_mobil', $operator, "%{$cari}%")->orWhere('no_plat', $operator, "%{$cari}%"))
                        ->orWhereHas('pelanggan', fn ($pq) => $pq->where('nama_pelanggan', $operator, "%{$cari}%"));
                });
            })
            ->orderByDesc('id_pengembalian')
            ->get();

        return view('admin.pengembalian.index', compact('pengembalianList', 'cari'));
    }

    public function create(Request $request): View
    {
        $transaksiBerjalan = TransaksiRental::query()
            ->with(['mobil', 'pelanggan'])
            ->where('status', 'Berjalan')
            ->doesntHave('pengembalian')
            ->orderBy('tanggal_kembali')
            ->get();

        $selectedRentalId = (string) old('id_rental', $request->query('id_rental', ''));
        $kondisiList = config('rental.kondisi_mobil', ['Baik', 'Perlu Perawatan', 'Rusak']);
        $today = now()->toDateString();

        return view('admin.pengembalian.create', compact(
            'transaksiBerjalan',
            'selectedRentalId',
            'kondisiList',
            'today'
        ));
    }

    public function store(Request $request, RentalService $rentalService): RedirectResponse
    {
        $kondisiList = config('rental.kondisi_mobil', ['Baik', 'Perlu Perawatan', 'Rusak']);

        $validated = $request->validate([
            'id_rental' => ['required', 'integer', 'exists:transaksi_rental,id_rental'],
            'tanggal_kembali_aktual' => ['required', 'date'],
            'kondisi_mobil' => ['required', 'string', Rule::in($kondisiList)],
            'denda' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $rentalService->catatPengembalian($validated);
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', 'Pengembalian gagal: ' . $e->getMessage());
        }

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian mobil berhasil dicatat. Status transaksi menjadi Selesai dan unit kembali Tersedia.');
    }

    public function edit(PengembalianMobil $pengembalian): View
    {
        $pengembalian->load(['transaksi.mobil', 'transaksi.pelanggan']);
        $kondisiList = config('rental.kondisi_mobil', ['Baik', 'Perlu Perawatan', 'Rusak']);
        if ($pengembalian->kondisi_mobil !== '' && ! in_array($pengembalian->kondisi_mobil, $kondisiList, true)) {
            $kondisiList[] = $pengembalian->kondisi_mobil;
        }

        return view('admin.pengembalian.edit', compact('pengembalian', 'kondisiList'));
    }

    public function update(Request $request, PengembalianMobil $pengembalian): RedirectResponse
    {
        $allowed = array_unique(array_merge(
            config('rental.kondisi_mobil', ['Baik', 'Perlu Perawatan', 'Rusak']),
            ['Rusak Ringan', 'Rusak Berat']
        ));

        $validated = $request->validate([
            'tanggal_kembali_aktual' => ['required', 'date'],
            'kondisi_mobil' => ['required', 'string', Rule::in($allowed)],
            'denda' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengembalian->update([
            'tanggal_kembali_aktual' => $validated['tanggal_kembali_aktual'],
            'kondisi_mobil' => $validated['kondisi_mobil'],
            'denda' => (float) $validated['denda'],
            'catatan' => trim((string) ($validated['catatan'] ?? '')),
        ]);

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Catatan pengembalian berhasil diperbarui.');
    }

    public function destroy(PengembalianMobil $pengembalian): RedirectResponse
    {
        $pengembalian->delete();

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Catatan pengembalian berhasil dihapus. Status rental tetap Selesai dan mobil tetap Tersedia.');
    }
}

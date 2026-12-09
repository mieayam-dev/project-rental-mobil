<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\TransaksiRental;
use App\Services\RentalService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $allowedStatus = config('rental.status_transaksi', ['Menunggu Konfirmasi', 'Berjalan', 'Selesai', 'Ditolak']);
        $statusFilter = trim((string) $request->query('status', ''));
        if (! in_array($statusFilter, $allowedStatus, true)) {
            $statusFilter = '';
        }

        $counts = [
            'Semua' => 0,
            'Menunggu Konfirmasi' => 0,
            'Berjalan' => 0,
            'Selesai' => 0,
            'Ditolak' => 0,
        ];

        $rawCounts = TransaksiRental::query()
            ->select('status', DB::raw('COUNT(*) as jml'))
            ->groupBy('status')
            ->get();

        foreach ($rawCounts as $row) {
            $jml = (int) $row->jml;
            if (array_key_exists($row->status, $counts)) {
                $counts[$row->status] = $jml;
            }
            $counts['Semua'] += $jml;
        }

        $transaksiList = TransaksiRental::query()
            ->with(['mobil', 'pelanggan'])
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->orderByRaw("CASE WHEN status = 'Menunggu Konfirmasi' THEN 0 ELSE 1 END")
            ->orderByDesc('id_rental')
            ->get();

        $totalTerlambat = TransaksiRental::query()
            ->where('status', 'Berjalan')
            ->whereDate('tanggal_kembali', '<', now()->toDateString())
            ->count();

        return view('admin.transaksi.index', compact('transaksiList', 'statusFilter', 'counts', 'totalTerlambat'));
    }

    public function create(): View
    {
        $mobilList = Mobil::query()->tersedia()->orderBy('nama_mobil')->get();
        $pelangganList = Pelanggan::query()->orderBy('nama_pelanggan')->get();
        $metodeList = config('rental.metode_pembayaran', []);
        $layananList = config('rental.layanan_pengambilan', []);
        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        return view('admin.transaksi.create', compact(
            'mobilList',
            'pelangganList',
            'metodeList',
            'layananList',
            'today',
            'tomorrow'
        ));
    }

    public function store(Request $request, RentalService $rentalService): RedirectResponse
    {
        $metodeKeys = array_keys(config('rental.metode_pembayaran', []));
        $layananList = config('rental.layanan_pengambilan', []);

        $request->merge([
            'kode_rental' => strtoupper(trim((string) $request->input('kode_rental'))),
        ]);

        $validated = $request->validate([
            'kode_rental' => ['required', 'string', 'max:30', 'unique:transaksi_rental,kode_rental'],
            'id_mobil' => ['required', 'integer', 'exists:mobil,id_mobil'],
            'id_pelanggan' => ['required', 'integer', 'exists:pelanggan,id_pelanggan'],
            'tanggal_rental' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after:tanggal_rental'],
            'lama_rental' => ['required', 'integer', 'min:1'],
            'total_harga' => ['nullable', 'numeric', 'min:0'],
            'metode_pembayaran' => ['required', 'string', Rule::in($metodeKeys)],
            'layanan_pengambilan' => ['required', 'string', Rule::in($layananList)],
            'catatan_pelanggan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kode_rental.unique' => 'Kode rental sudah digunakan.',
            'tanggal_kembali.after' => 'Tanggal kembali harus setelah tanggal rental.',
        ]);

        try {
            $rentalService->buatTransaksiAdmin($validated);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }

        return redirect()
            ->route('admin.transaksi.index')
            ->with('success', 'Transaksi rental berhasil ditambahkan.');
    }

    public function edit(TransaksiRental $transaksi): View
    {
        $pelangganList = Pelanggan::query()->orderBy('nama_pelanggan')->get();
        $mobilList = Mobil::query()
            ->where(function ($q) use ($transaksi) {
                $q->where('id_mobil', $transaksi->id_mobil)
                    ->orWhere('status', 'Tersedia');
            })
            ->orderBy('nama_mobil')
            ->get();

        $metodeList = config('rental.metode_pembayaran', []);
        $layananList = config('rental.layanan_pengambilan', []);
        $statusList = config('rental.status_transaksi', []);

        return view('admin.transaksi.edit', compact(
            'transaksi',
            'pelangganList',
            'mobilList',
            'metodeList',
            'layananList',
            'statusList'
        ));
    }

    public function update(Request $request, TransaksiRental $transaksi, RentalService $rentalService): RedirectResponse
    {
        $metodeKeys = array_keys(config('rental.metode_pembayaran', []));
        $layananList = config('rental.layanan_pengambilan', []);
        $statusList = config('rental.status_transaksi', []);

        $request->merge([
            'kode_rental' => strtoupper(trim((string) $request->input('kode_rental'))),
        ]);

        $validated = $request->validate([
            'kode_rental' => ['required', 'string', 'max:30', Rule::unique('transaksi_rental', 'kode_rental')->ignore($transaksi->id_rental, 'id_rental')],
            'id_mobil' => ['required', 'integer', 'exists:mobil,id_mobil'],
            'id_pelanggan' => ['required', 'integer', 'exists:pelanggan,id_pelanggan'],
            'tanggal_rental' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_rental'],
            'lama_rental' => ['required', 'integer', 'min:1'],
            'total_harga' => ['required', 'numeric', 'min:0'],
            'metode_pembayaran' => ['required', 'string', Rule::in($metodeKeys)],
            'layanan_pengambilan' => ['required', 'string', Rule::in($layananList)],
            'catatan_pelanggan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'string', Rule::in($statusList)],
        ]);

        try {
            $rentalService->perbaruiTransaksiAdmin($transaksi, $validated);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', 'Update gagal: ' . $e->getMessage());
        }

        return redirect()
            ->route('admin.transaksi.index')
            ->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function konfirmasi(Request $request, TransaksiRental $transaksi, RentalService $rentalService): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => ['required', Rule::in(['setujui', 'tolak'])],
        ]);

        try {
            $rentalService->konfirmasiTransaksi($transaksi, $validated['aksi']);
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.transaksi.index')
                ->with('error', $e->getMessage());
        }

        if ($validated['aksi'] === 'setujui') {
            return redirect()
                ->route('admin.transaksi.index')
                ->with('success', 'Permintaan sewa berhasil disetujui. Status transaksi berubah menjadi Berjalan dan mobil ditandai sebagai Disewa.');
        }

        return redirect()
            ->route('admin.transaksi.index')
            ->with('info', 'Permintaan sewa telah ditolak. Unit mobil tetap berstatus Tersedia.');
    }

    public function destroy(TransaksiRental $transaksi, RentalService $rentalService): RedirectResponse
    {
        try {
            $rentalService->hapusTransaksiAdmin($transaksi);
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.transaksi.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.transaksi.index')
            ->with('success', 'Transaksi rental berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\TransaksiRental;
use App\Services\BuktiStorageService;
use App\Services\RentalService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SewaController extends Controller
{
    public function create(Request $request, ?Mobil $mobil = null): View|RedirectResponse
    {
        if (! $mobil) {
            $id = (int) $request->query('id', 0);
            $mobil = Mobil::query()->find($id);
        }

        if (! $mobil || ! $mobil->isTersedia()) {
            return redirect()
                ->route('pelanggan.mobil')
                ->with('error', 'Mobil tidak tersedia atau sudah disewa.');
        }

        $today = now()->toDateString();
        $reqRental = (string) $request->query('tgl_rental', '');
        $reqKembali = (string) $request->query('tgl_kembali', '');

        $defaultRental = ($reqRental !== '' && $reqRental >= $today) ? $reqRental : $today;
        $minKembali = Carbon::parse($defaultRental)->addDay()->toDateString();
        $defaultKembali = ($reqKembali !== '' && $reqKembali > $defaultRental) ? $reqKembali : $minKembali;

        $diffDays = max(1, (int) Carbon::parse($defaultRental)->diffInDays(Carbon::parse($defaultKembali)));
        $defaultTotal = $diffDays * (int) $mobil->harga_sewa;

        $metodeList = config('rental.metode_pembayaran', []);
        $layananList = config('rental.layanan_pengambilan', []);
        $foto = $mobil->fotoInfo();

        return view('pelanggan.sewa', compact(
            'mobil',
            'today',
            'defaultRental',
            'defaultKembali',
            'minKembali',
            'diffDays',
            'defaultTotal',
            'metodeList',
            'layananList',
            'foto'
        ));
    }

    public function store(
        Request $request,
        RentalService $rentalService,
        BuktiStorageService $buktiStorage
    ): RedirectResponse {
        $metodeKeys = array_keys(config('rental.metode_pembayaran', []));
        $layananList = config('rental.layanan_pengambilan', []);

        $validated = $request->validate([
            'id_mobil' => ['required', 'integer', 'exists:mobil,id_mobil'],
            'tanggal_rental' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after:tanggal_rental'],
            'lama_rental' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'string', Rule::in($metodeKeys)],
            'layanan_pengambilan' => ['required', 'string', Rule::in($layananList)],
            'catatan_pelanggan' => ['nullable', 'string', 'max:1000'],
            'bukti_pembayaran' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'tanggal_kembali.after' => 'Tanggal kembali harus setelah tanggal rental.',
            'lama_rental.min' => 'Lama rental minimal 1 hari.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus JPG, PNG, atau WEBP.',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 4 MB.',
        ]);

        /** @var Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $storedPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            try {
                $storedPath = $buktiStorage->store($request->file('bukti_pembayaran'));
                $validated['bukti_pembayaran'] = $storedPath;
            } catch (RuntimeException $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        try {
            $transaksi = $rentalService->ajukanSewaPelanggan($pelanggan, $validated);
        } catch (DomainException $e) {
            if ($storedPath) {
                $buktiStorage->delete($storedPath);
            }

            return redirect()
                ->route('pelanggan.mobil')
                ->with('error', $e->getMessage());
        } catch (Throwable $e) {
            if ($storedPath) {
                $buktiStorage->delete($storedPath);
            }

            Log::error('Gagal menyimpan pengajuan sewa pelanggan', [
                'id_mobil' => $validated['id_mobil'] ?? null,
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala saat memproses pengajuan sewa. Silakan coba lagi beberapa saat.');
        }

        $message = $storedPath
            ? 'Pengajuan sewa & bukti pembayaran berhasil disimpan! Mengarahkan ke WhatsApp admin untuk konfirmasi.'
            : 'Pengajuan sewa berhasil dicatat! Unggah bukti pembayaran (bila transfer/QRIS) lalu konfirmasi ke WhatsApp admin.';

        return redirect()
            ->route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental])
            ->with('success', $message)
            ->with('open_wa', (bool) $storedPath);
    }

    public function uploadBukti(
        Request $request,
        string $kode,
        BuktiStorageService $buktiStorage
    ): RedirectResponse {
        /** @var Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $transaksi = TransaksiRental::query()
            ->where('kode_rental', $kode)
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->firstOrFail();

        if (! in_array($transaksi->status, ['Menunggu Konfirmasi', 'Berjalan'], true)) {
            return redirect()
                ->route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental])
                ->with('error', 'Bukti pembayaran tidak dapat diubah untuk transaksi dengan status ini.');
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'bukti_pembayaran.required' => 'Pilih file screenshot bukti pembayaran terlebih dahulu.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus JPG, PNG, atau WEBP.',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 4 MB.',
        ]);

        try {
            $newPath = $buktiStorage->store($request->file('bukti_pembayaran'));
        } catch (RuntimeException $e) {
            return redirect()
                ->route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental])
                ->with('error', $e->getMessage());
        }

        if (! empty($transaksi->bukti_pembayaran)) {
            $buktiStorage->delete($transaksi->bukti_pembayaran);
        }

        $transaksi->update(['bukti_pembayaran' => $newPath]);

        return redirect()
            ->route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental])
            ->with('success', 'Screenshot bukti pembayaran berhasil diunggah! Mengarahkan Anda ke WhatsApp admin.')
            ->with('open_wa', true);
    }

    public function konfirmasi(string $kode): View|RedirectResponse
    {
        /** @var Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $transaksi = TransaksiRental::query()
            ->with(['mobil', 'pelanggan'])
            ->where('kode_rental', $kode)
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->first();

        if (! $transaksi) {
            return redirect()->route('pelanggan.riwayat');
        }

        $payInfo = $transaksi->paymentInfo();
        $waUrl = $transaksi->whatsappBookingUrl();
        $adminWaDisplay = config('rental.admin_wa_display', '0812-1800-3620');

        return view('pelanggan.konfirmasi_wa', compact('transaksi', 'payInfo', 'waUrl', 'adminWaDisplay'));
    }

    public function riwayat(): View
    {
        /** @var Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $transaksiList = TransaksiRental::query()
            ->with('mobil')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id_rental')
            ->get();

        return view('pelanggan.riwayat', compact('transaksiList', 'pelanggan'));
    }
}

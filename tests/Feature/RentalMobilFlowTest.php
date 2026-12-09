<?php

namespace Tests\Feature;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\PengembalianMobil;
use App\Models\TransaksiRental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalMobilFlowTest extends TestCase
{
    use RefreshDatabase;

    private function seedBasicData(): array
    {
        $admin = User::create([
            'username' => 'admin',
            'password' => md5('admin123'), // legacy MD5 format from rental_mobil.sql
            'nama_lengkap' => 'Administrator',
        ]);

        $mobil = Mobil::create([
            'kode_mobil' => 'MBL001',
            'nama_mobil' => 'Toyota Avanza',
            'no_plat' => 'B 1021 ABC',
            'jenis' => 'MPV',
            'harga_sewa' => 350000,
            'status' => 'Tersedia',
        ]);

        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'PLG001',
            'nama_pelanggan' => 'Budi Santoso',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 1',
            'no_ktp' => '3171010101010001',
        ]);

        return compact('admin', 'mobil', 'pelanggan');
    }

    public function test_public_pages_render_cars_and_search(): void
    {
        $this->seedBasicData();

        $this->get('/')
            ->assertOk()
            ->assertSee('Temukan Mobil Terbaikmu')
            ->assertSee('Toyota Avanza');

        $this->get('/mobil?cari=MPV')
            ->assertOk()
            ->assertSee('Toyota Avanza')
            ->assertSee('MBL001');
    }

    public function test_customer_auth_booking_admin_approval_and_return_flow(): void
    {
        ['admin' => $admin, 'mobil' => $mobil, 'pelanggan' => $pelanggan] = $this->seedBasicData();

        // 1. Customer login with kode_pelanggan & no_ktp
        $this->post('/masuk', [
            'kode_pelanggan' => 'PLG001',
            'no_ktp' => '3171010101010001',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($pelanggan, 'pelanggan');

        // 2. Customer opens booking page and submits rental request
        $this->get(route('pelanggan.sewa.create', $mobil))
            ->assertOk()
            ->assertSee('Ajukan Sewa Mobil')
            ->assertSee('Toyota Avanza');

        $start = now()->toDateString();
        $end = now()->addDays(2)->toDateString();

        $response = $this->post('/sewa', [
            'id_mobil' => $mobil->id_mobil,
            'tanggal_rental' => $start,
            'tanggal_kembali' => $end,
            'lama_rental' => 2,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'layanan_pengambilan' => 'Ambil di Showroom',
            'catatan_pelanggan' => 'Ambil jam 09.00 WIB',
        ]);

        $transaksi = TransaksiRental::firstOrFail();
        $response->assertRedirect(route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental]));
        $this->assertSame('Menunggu Konfirmasi', $transaksi->status);
        $this->assertEquals(700000.00, (float) $transaksi->total_harga);
        $this->assertSame('Tersedia', $mobil->fresh()->status);

        // 3. Confirmation page shows WhatsApp link & booking details
        $this->get(route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental]))
            ->assertOk()
            ->assertSee($transaksi->kode_rental)
            ->assertSee('https://wa.me/');

        // 4. Customer sees booking in riwayat
        $this->get('/riwayat')
            ->assertOk()
            ->assertSee($transaksi->kode_rental)
            ->assertSee('Menunggu Konfirmasi');

        // 5. Admin login using legacy MD5 password upgrades password to Bcrypt
        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertTrue(Hash::check('admin123', $admin->fresh()->password));

        // 6. Admin dashboard renders KPI cards
        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Menunggu Konfirmasi');

        // 7. Admin approves booking -> transaksi Berjalan, mobil Disewa
        $this->post(route('admin.transaksi.konfirmasi', $transaksi), ['aksi' => 'setujui'])
            ->assertRedirect(route('admin.transaksi.index'));

        $this->assertSame('Berjalan', $transaksi->fresh()->status);
        $this->assertSame('Disewa', $mobil->fresh()->status);

        // 8. Admin records return with Perlu Perawatan -> transaksi Selesai, mobil Tersedia
        $this->post(route('admin.pengembalian.store'), [
            'id_rental' => $transaksi->id_rental,
            'tanggal_kembali_aktual' => $end,
            'kondisi_mobil' => 'Perlu Perawatan',
            'denda' => 50000,
            'catatan' => 'Baret tipis bumper',
        ])->assertRedirect(route('admin.pengembalian.index'));

        $this->assertSame('Selesai', $transaksi->fresh()->status);
        $this->assertSame('Tersedia', $mobil->fresh()->status);
        $this->assertDatabaseHas('pengembalian_mobil', [
            'id_rental' => $transaksi->id_rental,
            'kondisi_mobil' => 'Perlu Perawatan',
            'denda' => 50000,
        ]);

        // 9. Admin riwayat shows final status
        $this->get('/admin/riwayat?cari=' . $transaksi->kode_rental)
            ->assertOk()
            ->assertSee($transaksi->kode_rental)
            ->assertSee('Selesai');
    }

    public function test_admin_crud_and_delete_protections(): void
    {
        ['admin' => $admin, 'mobil' => $mobil, 'pelanggan' => $pelanggan] = $this->seedBasicData();
        $this->actingAs($admin, 'admin');

        // Create car
        $this->post(route('admin.mobil.store'), [
            'kode_mobil' => 'MBL099',
            'nama_mobil' => 'Honda Civic',
            'no_plat' => 'B 9999 CIV',
            'jenis' => 'Sedan',
            'harga_sewa' => 600000,
            'status' => 'Tersedia',
        ])->assertRedirect(route('admin.mobil.index'));

        $civic = Mobil::where('kode_mobil', 'MBL099')->firstOrFail();

        // Admin creates direct transaction -> Civic becomes Disewa
        $this->post(route('admin.transaksi.store'), [
            'kode_rental' => 'RNT999',
            'id_mobil' => $civic->id_mobil,
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'tanggal_rental' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'lama_rental' => 1,
            'total_harga' => 600000,
            'metode_pembayaran' => 'Bayar di Tempat (COD / Tunai)',
            'layanan_pengambilan' => 'Ambil di Showroom',
        ])->assertRedirect(route('admin.transaksi.index'));

        $this->assertSame('Disewa', $civic->fresh()->status);

        // Cannot delete car or customer that has transactions
        $this->delete(route('admin.mobil.destroy', $civic))
            ->assertRedirect(route('admin.mobil.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($civic);

        $this->delete(route('admin.pelanggan.destroy', $pelanggan))
            ->assertRedirect(route('admin.pelanggan.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($pelanggan);

        // Deleting running transaction restores car to Tersedia
        $transaksi = TransaksiRental::where('kode_rental', 'RNT999')->firstOrFail();
        $this->delete(route('admin.transaksi.destroy', $transaksi))
            ->assertRedirect(route('admin.transaksi.index'))
            ->assertSessionHas('success');

        $this->assertSame('Tersedia', $civic->fresh()->status);

        // Now deleting unused car succeeds
        $this->delete(route('admin.mobil.destroy', $civic))
            ->assertRedirect(route('admin.mobil.index'))
            ->assertSessionHas('success');
        $this->assertModelMissing($civic);
    }

    public function test_seeder_populates_full_initial_dataset(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('mobil', 16);
        $this->assertDatabaseCount('pelanggan', 4);
        $this->assertDatabaseCount('transaksi_rental', 5);
        $this->assertDatabaseCount('pengembalian_mobil', 1);
    }

    public function test_payment_proof_upload_wa_redirect_and_admin_preview(): void
    {
        Storage::fake('uploads');
        ['admin' => $admin, 'mobil' => $mobil, 'pelanggan' => $pelanggan] = $this->seedBasicData();

        $this->actingAs($pelanggan, 'pelanggan');

        $proof = UploadedFile::fake()->image('bukti-bca.jpg', 800, 600);

        $response = $this->post('/sewa', [
            'id_mobil' => $mobil->id_mobil,
            'tanggal_rental' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'lama_rental' => 1,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'layanan_pengambilan' => 'Ambil di Showroom',
            'bukti_pembayaran' => $proof,
        ]);

        $transaksi = TransaksiRental::firstOrFail();
        $response
            ->assertRedirect(route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental]))
            ->assertSessionHas('open_wa', true);

        $this->assertNotNull($transaksi->bukti_pembayaran);
        Storage::disk('uploads')->assertExists($transaksi->bukti_pembayaran);
        $this->assertStringContainsString('Sudah%20diunggah%20di%20sistem', $transaksi->whatsappBookingUrl());

        // Customer can also replace proof on confirmation page
        $oldPath = $transaksi->bukti_pembayaran;
        $newProof = UploadedFile::fake()->image('bukti-baru.png', 900, 600);

        $this->post(route('pelanggan.konfirmasi.bukti', ['kode' => $transaksi->kode_rental]), [
            'bukti_pembayaran' => $newProof,
        ])->assertRedirect(route('pelanggan.konfirmasi', ['kode' => $transaksi->kode_rental]))
            ->assertSessionHas('open_wa', true);

        $transaksi->refresh();
        Storage::disk('uploads')->assertMissing($oldPath);
        Storage::disk('uploads')->assertExists($transaksi->bukti_pembayaran);

        // Non-image upload is rejected
        $this->post(route('pelanggan.konfirmasi.bukti', ['kode' => $transaksi->kode_rental]), [
            'bukti_pembayaran' => UploadedFile::fake()->create('malware.php', 10),
        ])->assertSessionHasErrors('bukti_pembayaran');

        // Admin sees payment proof preview button in Transaksi & Riwayat
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.transaksi.index'))
            ->assertOk()
            ->assertSee('Lihat Bukti')
            ->assertSee($transaksi->buktiPembayaranUrl(), false);

        $this->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSee('Lihat Bukti');
    }

    public function test_realtime_overdue_and_expired_pending_badges_and_late_fee(): void
    {
        ['admin' => $admin, 'mobil' => $mobil, 'pelanggan' => $pelanggan] = $this->seedBasicData();

        $overdue = TransaksiRental::create([
            'kode_rental' => 'RNTOVERDUE',
            'id_mobil' => $mobil->id_mobil,
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'tanggal_rental' => now()->subDays(5)->toDateString(),
            'tanggal_kembali' => now()->subDays(3)->toDateString(),
            'lama_rental' => 2,
            'total_harga' => 700000,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'layanan_pengambilan' => 'Ambil di Showroom',
            'status' => 'Berjalan',
        ]);

        $expiredPending = TransaksiRental::create([
            'kode_rental' => 'RNTPENDINGOLD',
            'id_mobil' => $mobil->id_mobil,
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'tanggal_rental' => now()->subDays(2)->toDateString(),
            'tanggal_kembali' => now()->subDay()->toDateString(),
            'lama_rental' => 1,
            'total_harga' => 350000,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'layanan_pengambilan' => 'Ambil di Showroom',
            'status' => 'Menunggu Konfirmasi',
        ]);

        $this->assertTrue($overdue->isTerlambat());
        $this->assertSame(3, $overdue->hariTerlambat());
        $this->assertEquals(1050000.0, $overdue->estimasiDendaKeterlambatan());
        $this->assertTrue($expiredPending->isPendingKadaluarsa());

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 transaksi berjalan');

        $this->get(route('admin.transaksi.index'))
            ->assertOk()
            ->assertSee('Terlambat 3 hari')
            ->assertSee('Lewat tanggal sewa')
            ->assertSee('Kembalikan');

        $this->get(route('admin.pengembalian.create', ['id_rental' => $overdue->id_rental]))
            ->assertOk()
            ->assertSee('[Terlambat 3 hari]');
    }

    public function test_vercel_blob_payment_proof_upload_and_delete(): void
    {
        config(['services.vercel_blob.token' => 'vercel_blob_rw_test_token']);

        $blobUrl = 'https://demo123.public.blob.vercel-storage.com/bukti-pembayaran/test-abc123.jpg';

        Http::fake([
            'https://blob.vercel-storage.com/bukti-pembayaran/*' => Http::response([
                'url' => $blobUrl,
                'pathname' => 'bukti-pembayaran/test-abc123.jpg',
            ], 200),
            'https://blob.vercel-storage.com/delete' => Http::response([], 200),
        ]);

        ['admin' => $admin, 'mobil' => $mobil, 'pelanggan' => $pelanggan] = $this->seedBasicData();
        $this->actingAs($pelanggan, 'pelanggan');

        $this->post('/sewa', [
            'id_mobil' => $mobil->id_mobil,
            'tanggal_rental' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'lama_rental' => 1,
            'metode_pembayaran' => 'QRIS',
            'layanan_pengambilan' => 'Ambil di Showroom',
            'bukti_pembayaran' => UploadedFile::fake()->image('qris-proof.jpg', 600, 600),
        ])->assertSessionHas('open_wa', true);

        $transaksi = TransaksiRental::firstOrFail();
        $this->assertSame($blobUrl, $transaksi->bukti_pembayaran);
        $this->assertSame($blobUrl, $transaksi->buktiPembayaranUrl());

        $this->actingAs($admin, 'admin');
        $this->delete(route('admin.transaksi.destroy', $transaksi))
            ->assertRedirect(route('admin.transaksi.index'));

        Http::assertSent(fn ($request) => $request->method() === 'PUT'
            && str_starts_with($request->url(), 'https://blob.vercel-storage.com/bukti-pembayaran/')
            && $request->hasHeader('x-api-version', '7'));

        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && $request->url() === 'https://blob.vercel-storage.com/delete'
            && ($request['urls'] ?? []) === [$blobUrl]);
    }

    public function test_duplicate_customer_and_pending_booking_are_blocked(): void
    {
        ['mobil' => $mobil, 'pelanggan' => $pelanggan] = $this->seedBasicData();

        // Case-insensitive duplicate kode_pelanggan and duplicate no_telepon are rejected
        $this->post('/daftar', [
            'kode_pelanggan' => 'plg001',
            'nama_pelanggan' => 'Duplikat',
            'no_telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'no_ktp' => '3171010101019999',
        ])->assertSessionHasErrors(['kode_pelanggan', 'no_telepon']);

        // Customer cannot create duplicate Menunggu Konfirmasi booking for the same car
        $this->actingAs($pelanggan, 'pelanggan');
        $payload = [
            'id_mobil' => $mobil->id_mobil,
            'tanggal_rental' => now()->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'lama_rental' => 1,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'layanan_pengambilan' => 'Ambil di Showroom',
        ];

        $this->post('/sewa', $payload)->assertRedirect();
        $this->assertDatabaseCount('transaksi_rental', 1);

        $this->post('/sewa', $payload)
            ->assertRedirect(route('pelanggan.mobil'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('transaksi_rental', 1);
    }
}

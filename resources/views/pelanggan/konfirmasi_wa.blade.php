@extends('layouts.pelanggan')

@section('title', 'Konfirmasi WhatsApp | Rental Mobil')

@section('content')
<section class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Konfirmasi Pesanan via WhatsApp</h1>
            <p>Unggah bukti pembayaran dan kirim rincian pengajuan sewa ke WhatsApp admin agar pesanan segera disetujui.</p>
        </div>
        <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-outline btn-sm">Ke Riwayat Rental</a>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="confirm-wrap">
            <div class="panel-card">
                <div class="confirm-status-head">
                    <div>
                        <div style="font-size:12px; color:var(--muted); margin-bottom:2px;">Kode Booking</div>
                        <h2 style="font-size:20px; font-weight:600; color:var(--ink);">{{ $transaksi->kode_rental }}</h2>
                    </div>
                    <span class="badge {{ $transaksi->pelangganBadgeClass() }}">{{ $transaksi->status }}</span>
                </div>

                @if (session('error'))
                    <div class="alert alert-error" style="margin-bottom:18px;">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" style="margin-bottom:18px;">{{ $errors->first() }}</div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success" style="margin-bottom:18px;">
                        {{ session('success') }}
                    </div>
                @elseif ($transaksi->status === 'Menunggu Konfirmasi')
                    <div class="alert alert-success" style="margin-bottom:18px;">
                        Pengajuan sewa berhasil dicatat! Lanjutkan konfirmasi ke WhatsApp admin agar pesanan Anda dicek dan disetujui.
                    </div>
                @endif

                @if (session('open_wa'))
                    <div class="wa-redirect-banner" id="waRedirectBanner">
                        <span>Mengarahkan otomatis ke WhatsApp admin dalam <strong id="waCountdown">2</strong> detik...</span>
                        <button type="button" class="copy-btn" onclick="cancelAutoWa()">Batalkan</button>
                    </div>
                @endif

                <div class="confirm-steps">
                    <div class="confirm-step">
                        <strong>1. Lakukan Pembayaran</strong>
                        Bayar sesuai metode yang dipilih (atau siapkan tunai jika COD).
                    </div>
                    <div class="confirm-step">
                        <strong>2. Unggah Bukti &amp; Buka WA</strong>
                        Screenshot bukti pembayaran tersimpan di panel admin, lalu konfirmasi ke WhatsApp.
                    </div>
                    <div class="confirm-step">
                        <strong>3. Persetujuan Admin</strong>
                        Admin memeriksa bukti pembayaran dan menyetujui pesanan menjadi <em>Berjalan</em>.
                    </div>
                </div>

                <div class="spec-list" style="margin-top:0; border-top:none; padding-top:0;">
                    <div class="spec-row">
                        <span>Penyewa</span>
                        <span>{{ $transaksi->pelanggan?->nama_pelanggan ?? '-' }}</span>
                    </div>
                    <div class="spec-row">
                        <span>Unit Mobil</span>
                        <span>{{ $transaksi->mobil?->nama_mobil ?? '-' }} ({{ $transaksi->mobil?->no_plat ?? '-' }})</span>
                    </div>
                    <div class="spec-row">
                        <span>Jadwal Sewa</span>
                        <span>{{ $transaksi->tanggal_rental?->format('d-m-Y') }} s/d {{ $transaksi->tanggal_kembali?->format('d-m-Y') }} ({{ $transaksi->lama_rental }} hari)</span>
                    </div>
                    <div class="spec-row">
                        <span>Pengambilan Unit</span>
                        <span>{{ $transaksi->layanan_pengambilan }}</span>
                    </div>
                    <div class="spec-row">
                        <span>Metode Pembayaran</span>
                        <span>{{ $transaksi->metode_pembayaran }}</span>
                    </div>
                    @if (! empty($transaksi->catatan_pelanggan))
                        <div class="spec-row">
                            <span>Catatan</span>
                            <span>{{ $transaksi->catatan_pelanggan }}</span>
                        </div>
                    @endif
                </div>

                @if ($payInfo)
                    <div class="payment-info-box {{ ($payInfo['code'] ?? '') === 'qris' ? 'is-qris' : '' }}" style="margin-top:18px;">
                        <div class="payment-info-layout">
                            <div class="payment-info-details">
                                <div class="pay-title">
                                    <span class="pay-title-brand">
                                        <x-payment-logo :code="$payInfo['code'] ?? 'bca'" />
                                        <span>Info Pembayaran - {{ $payInfo['label'] }}</span>
                                    </span>
                                    @if (in_array($payInfo['kategori'], ['Transfer Bank', 'E-Wallet'], true))
                                        <button type="button" class="copy-btn" onclick="salinRekening('{{ preg_replace('/[^0-9]/', '', $payInfo['tujuan']) }}', this)">Salin Nomor</button>
                                    @endif
                                </div>
                                <div class="pay-account">{{ $payInfo['tujuan'] }}</div>
                                <div class="pay-holder">a.n. {{ $payInfo['atas_nama'] }}</div>
                                <div class="pay-note">{{ $payInfo['instruksi'] }}</div>
                            </div>
                            @if (($payInfo['code'] ?? '') === 'qris')
                                <div class="payment-info-qris">
                                    <x-qris-sample />
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="bukti-section">
                    <div class="bukti-head">
                        <strong>Screenshot Bukti Pembayaran</strong>
                        @if ($transaksi->hasBuktiPembayaran())
                            <span class="badge badge-ok">Sudah Diunggah</span>
                        @else
                            <span class="badge badge-muted">Belum Diunggah</span>
                        @endif
                    </div>

                    @if ($transaksi->hasBuktiPembayaran())
                        <div class="bukti-uploaded-preview">
                            <a href="{{ $transaksi->buktiPembayaranUrl() }}" target="_blank" rel="noopener">
                                <img src="{{ $transaksi->buktiPembayaranUrl() }}" alt="Bukti pembayaran {{ $transaksi->kode_rental }}">
                            </a>
                            <div class="bukti-uploaded-meta">
                                <span>Bukti pembayaran sudah masuk dan dapat dicek langsung oleh admin.</span>
                                <a href="{{ $transaksi->buktiPembayaranUrl() }}" target="_blank" rel="noopener" class="copy-btn">Buka Ukuran Penuh</a>
                            </div>
                        </div>
                    @endif

                    @if (in_array($transaksi->status, ['Menunggu Konfirmasi', 'Berjalan'], true))
                        <form action="{{ route('pelanggan.konfirmasi.bukti', ['kode' => $transaksi->kode_rental]) }}" method="POST" enctype="multipart/form-data" class="bukti-upload-form">
                            @csrf
                            <label for="bukti_file_konfirmasi" class="bukti-file-label">
                                {{ $transaksi->hasBuktiPembayaran() ? 'Ganti Screenshot Bukti Pembayaran' : 'Unggah Screenshot Bukti Pembayaran' }}
                            </label>
                            <div class="bukti-upload-row">
                                <input type="file" id="bukti_file_konfirmasi" name="bukti_pembayaran" accept="image/jpeg,image/png,image/webp,image/*" required>
                                <button type="submit" class="btn btn-gold btn-sm">Simpan Bukti &amp; Lanjut WA</button>
                            </div>
                        </form>
                    @endif
                </div>

                <div class="total-box" style="margin-top:18px;">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-value">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</span>
                </div>

                <div class="form-actions" style="margin-top:24px;">
                    <a href="{{ $waUrl }}" id="waActionLink" target="_blank" rel="noopener" class="btn btn-wa">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        Lanjutkan Konfirmasi ke WhatsApp
                    </a>
                    <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-outline">Lihat Riwayat Pesanan</a>
                </div>
                <p class="wa-hint">
                    WhatsApp Admin: <strong>{{ $adminWaDisplay }}</strong>. Pesan detail booking sudah otomatis terisi saat Anda membuka WhatsApp.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function salinRekening(nomor, btn) {
    if (!navigator.clipboard) return;
    navigator.clipboard.writeText(nomor).then(function () {
        var orig = btn.innerText;
        btn.innerText = 'Tersalin!';
        setTimeout(function () { btn.innerText = orig; }, 1600);
    });
}

@if (session('open_wa'))
(function () {
    var waUrl = @json($waUrl);
    var seconds = 2;
    var el = document.getElementById('waCountdown');
    var banner = document.getElementById('waRedirectBanner');
    var timer = setInterval(function () {
        seconds--;
        if (el) el.innerText = String(Math.max(0, seconds));
        if (seconds <= 0) {
            clearInterval(timer);
            if (banner) {
                banner.innerHTML = '<span>Jika WhatsApp tidak terbuka otomatis, tekan tombol hijau <strong>Lanjutkan Konfirmasi ke WhatsApp</strong> di bawah.</span>';
            }
            window.location.href = waUrl;
        }
    }, 1000);

    window.cancelAutoWa = function () {
        clearInterval(timer);
        if (banner) banner.remove();
    };
})();
@endif
</script>
@endpush

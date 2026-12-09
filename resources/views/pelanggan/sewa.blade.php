@extends('layouts.pelanggan')

@section('title', 'Sewa ' . $mobil->nama_mobil . ' | Rental Mobil')

@section('content')
<section class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Ajukan Sewa Mobil</h1>
            <p>Lengkapi jadwal dan metode pembayaran atas nama {{ auth('pelanggan')->user()->nama_pelanggan }}, lalu konfirmasi via WhatsApp.</p>
        </div>
        <a href="{{ route('pelanggan.mobil') }}" class="btn btn-outline btn-sm">Kembali ke Daftar</a>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:18px;">{{ $errors->first() }}</div>
        @endif

        <div class="detail-layout">
            <aside class="panel-card detail-sidebar">
                <div class="car-showcase-stage {{ $foto['studio'] ? 'is-studio' : 'is-photo' }}">
                    <img src="{{ $foto['src'] }}" alt="Foto {{ $mobil->nama_mobil }}">
                </div>
                <span class="badge badge-ok" style="margin-bottom:10px;">Tersedia</span>
                <h2 style="font-size:22px; font-weight:600; color:var(--ink);">{{ $mobil->nama_mobil }}</h2>
                <div class="spec-list">
                    <div class="spec-row">
                        <span>Kode Mobil</span>
                        <span>{{ $mobil->kode_mobil }}</span>
                    </div>
                    <div class="spec-row">
                        <span>Jenis Kendaraan</span>
                        <span>{{ $mobil->jenis }}</span>
                    </div>
                    <div class="spec-row">
                        <span>Nomor Plat</span>
                        <span>{{ $mobil->no_plat }}</span>
                    </div>
                    <div class="spec-row">
                        <span>Tarif Sewa</span>
                        <span style="color:var(--gold-dark); font-weight:600;">Rp {{ number_format((float) $mobil->harga_sewa, 0, ',', '.') }} / hari</span>
                    </div>
                </div>

                <div class="sidebar-summary-box">
                    <div class="sidebar-summary-row">
                        <span>Durasi Sewa</span>
                        <strong id="sidebar_lama_view">{{ $diffDays }} hari</strong>
                    </div>
                    <div class="sidebar-summary-row is-total">
                        <span>Estimasi Total</span>
                        <strong id="sidebar_total_view">Rp {{ number_format($defaultTotal, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </aside>

            <div class="panel-card detail-form-card">
                <div class="detail-form-head">
                    <h2 style="font-size:20px; font-weight:600; margin-bottom:4px;">Form Pengajuan Sewa</h2>
                    <p style="font-size:13.5px; color:var(--muted);">Pilih jadwal, metode pembayaran, dan unggah bukti pembayaran agar langsung diarahkan ke WhatsApp admin.</p>
                </div>

                <form action="{{ route('pelanggan.sewa.store') }}" method="POST" enctype="multipart/form-data" class="detail-form-shell">
                    @csrf
                    <input type="hidden" name="id_mobil" value="{{ $mobil->id_mobil }}">
                    <input type="hidden" id="harga" value="{{ (int) $mobil->harga_sewa }}">

                    <div class="form-scrollpane">

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="tanggal_rental">Tanggal Rental</label>
                            <input type="date" id="tanggal_rental" name="tanggal_rental" min="{{ $today }}" value="{{ old('tanggal_rental', $defaultRental) }}" onchange="syncTanggal()" required>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_kembali">Tanggal Kembali</label>
                            <input type="date" id="tanggal_kembali" name="tanggal_kembali" min="{{ $minKembali }}" value="{{ old('tanggal_kembali', $defaultKembali) }}" onchange="syncTanggal()" required>
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="lama">Lama Rental (hari)</label>
                            <input type="number" name="lama_rental" id="lama" min="1" value="{{ old('lama_rental', $diffDays) }}" oninput="hitung()" required>
                        </div>

                        <div class="form-group">
                            <label for="layanan_pengambilan">Pengambilan Unit</label>
                            <select name="layanan_pengambilan" id="layanan_pengambilan" required>
                                @foreach ($layananList as $layanan)
                                    <option value="{{ $layanan }}" {{ old('layanan_pengambilan') === $layanan ? 'selected' : '' }}>{{ $layanan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @php
                        $selectedMetode = old('metode_pembayaran', array_key_first($metodeList));
                    @endphp
                    <div class="form-group">
                        <label id="metode_pembayaran_label">Metode Pembayaran</label>
                        <div class="payment-option-grid" role="radiogroup" aria-labelledby="metode_pembayaran_label">
                            @foreach ($metodeList as $key => $info)
                                @php $code = $info['code'] ?? 'bca'; @endphp
                                <label class="payment-option {{ $selectedMetode === $key ? 'is-selected' : '' }}">
                                    <input
                                        type="radio"
                                        name="metode_pembayaran"
                                        value="{{ $key }}"
                                        data-code="{{ $code }}"
                                        {{ $selectedMetode === $key ? 'checked' : '' }}
                                        onchange="updatePaymentInfo()"
                                        required
                                    >
                                    <x-payment-logo :code="$code" />
                                    <span class="payment-option-text">
                                        <strong>{{ $info['short_label'] ?? $info['label'] }}</strong>
                                        <small>{{ $info['short_sub'] ?? $info['kategori'] }}</small>
                                    </span>
                                    <span class="payment-option-check" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div class="payment-info-box" id="payment_info_box">
                            <div class="payment-info-layout">
                                <div class="payment-info-details">
                                    <div class="pay-title">
                                        <span class="pay-title-brand">
                                            <span id="pay_logo_slot"></span>
                                            <span id="pay_label"></span>
                                        </span>
                                    </div>
                                    <div class="pay-account" id="pay_tujuan"></div>
                                    <div class="pay-holder" id="pay_holder"></div>
                                    <div class="pay-note" id="pay_instruksi"></div>
                                </div>
                                <div class="payment-info-qris" id="qris_sample_wrap" hidden>
                                    <x-qris-sample />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bukti_pembayaran">Screenshot Bukti Pembayaran</label>
                        <div class="upload-box" id="upload_box">
                            <input
                                type="file"
                                id="bukti_pembayaran"
                                name="bukti_pembayaran"
                                accept="image/jpeg,image/png,image/webp,image/*"
                                onchange="previewBukti(this)"
                            >
                            <div class="upload-placeholder" id="upload_placeholder">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                <strong>Pilih atau ambil screenshot bukti bayar</strong>
                                <span id="upload_hint">Format JPG, PNG, WEBP (maks. 4 MB). Setelah kirim, langsung diarahkan ke WhatsApp admin.</span>
                            </div>
                            <div class="upload-preview" id="upload_preview" hidden>
                                <img id="upload_preview_img" src="" alt="Pratinjau bukti pembayaran">
                                <div class="upload-preview-meta">
                                    <span id="upload_preview_name"></span>
                                    <button type="button" class="copy-btn" onclick="resetBukti()">Ganti / Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="catatan_pelanggan">Catatan Tambahan (Opsional)</label>
                        <textarea id="catatan_pelanggan" name="catatan_pelanggan" rows="2" placeholder="Contoh: Jam pengambilan 09.00 WIB, alamat antar, atau permintaan khusus lainnya">{{ old('catatan_pelanggan') }}</textarea>
                    </div>
                    </div>

                    <div class="form-sticky-footer">
                        <div class="total-box" style="margin-top:0;">
                            <span class="total-label">Total Estimasi Pembayaran</span>
                            <span class="total-value" id="total_view">Rp {{ number_format($defaultTotal, 0, ',', '.') }}</span>
                        </div>

                        <p class="wa-hint" style="margin-top:10px;">
                            Pesanan berstatus <strong>Menunggu Konfirmasi</strong> sampai admin mengecek bukti pembayaran &amp; konfirmasi WhatsApp Anda.
                        </p>

                        <div class="form-actions" style="margin-top:14px;">
                            <button type="submit" class="btn btn-gold">Ajukan Sewa &amp; Lanjut ke WA</button>
                            <a href="{{ route('pelanggan.mobil') }}" class="btn btn-outline">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    var PAYMENT_DETAILS = @json($metodeList);

    function hitung() {
        var harga = parseInt(document.getElementById('harga').value || 0, 10);
        var lama = parseInt(document.getElementById('lama').value || 0, 10);
        if (lama < 1) lama = 1;
        var total = harga * lama;
        var formatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        document.getElementById('total_view').innerText = formatted;
        var sideTotal = document.getElementById('sidebar_total_view');
        var sideLama = document.getElementById('sidebar_lama_view');
        if (sideTotal) sideTotal.innerText = formatted;
        if (sideLama) sideLama.innerText = lama + ' hari';
    }

    function syncTanggal() {
        var tglMulaiEl = document.getElementById('tanggal_rental');
        var tglKembaliEl = document.getElementById('tanggal_kembali');
        var tglMulai = tglMulaiEl.value;
        var tglKembali = tglKembaliEl.value;
        if (tglMulai) {
            var nextDay = new Date(tglMulai);
            nextDay.setDate(nextDay.getDate() + 1);
            var minKembali = nextDay.toISOString().split('T')[0];
            tglKembaliEl.min = minKembali;
            if (!tglKembali || tglKembali <= tglMulai) {
                tglKembaliEl.value = minKembali;
                tglKembali = minKembali;
            }
        }
        if (tglMulai && tglKembali) {
            var d1 = new Date(tglMulai);
            var d2 = new Date(tglKembali);
            var selisih = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
            if (selisih >= 1) {
                document.getElementById('lama').value = selisih;
                hitung();
            }
        }
    }

    function updatePaymentInfo() {
        var checked = document.querySelector('input[name="metode_pembayaran"]:checked');
        var box = document.getElementById('payment_info_box');
        var allOptions = document.querySelectorAll('.payment-option');
        for (var i = 0; i < allOptions.length; i++) {
            var radio = allOptions[i].querySelector('input[type="radio"]');
            allOptions[i].classList.toggle('is-selected', Boolean(radio && radio.checked));
        }

        if (!checked || !box) return;
        var info = PAYMENT_DETAILS[checked.value];
        if (!info) {
            box.style.display = 'none';
            return;
        }
        box.style.display = 'block';
        box.classList.toggle('is-qris', info.code === 'qris');
        document.getElementById('pay_label').innerText = info.label;
        document.getElementById('pay_tujuan').innerText = info.tujuan;
        document.getElementById('pay_holder').innerText = 'a.n. ' + info.atas_nama;
        document.getElementById('pay_instruksi').innerText = info.instruksi;

        var slot = document.getElementById('pay_logo_slot');
        var badge = checked.closest('.payment-option')?.querySelector('.payment-logo-badge');
        if (slot && badge) {
            slot.innerHTML = badge.outerHTML;
        }

        var hint = document.getElementById('upload_hint');
        if (hint) {
            hint.innerText = info.code === 'cod'
                ? 'Opsional untuk metode Bayar di Tempat (COD / Tunai).'
                : 'Format JPG, PNG, WEBP (maks. 4 MB). Setelah kirim, langsung diarahkan ke WhatsApp admin.';
        }

        var qrisWrap = document.getElementById('qris_sample_wrap');
        if (qrisWrap) {
            qrisWrap.hidden = info.code !== 'qris';
        }
    }

    function previewBukti(input) {
        var placeholder = document.getElementById('upload_placeholder');
        var preview = document.getElementById('upload_preview');
        var previewImg = document.getElementById('upload_preview_img');
        var previewName = document.getElementById('upload_preview_name');
        if (!input || !input.files || !input.files[0]) {
            resetBukti();
            return;
        }
        var file = input.files[0];
        var reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewName.innerText = file.name;
            placeholder.hidden = true;
            preview.hidden = false;
        };
        reader.readAsDataURL(file);
    }

    function resetBukti() {
        var input = document.getElementById('bukti_pembayaran');
        var placeholder = document.getElementById('upload_placeholder');
        var preview = document.getElementById('upload_preview');
        var previewImg = document.getElementById('upload_preview_img');
        if (input) input.value = '';
        if (previewImg) previewImg.src = '';
        if (preview) preview.hidden = true;
        if (placeholder) placeholder.hidden = false;
    }

    document.addEventListener('DOMContentLoaded', function () {
        hitung();
        updatePaymentInfo();
    });
</script>
@endpush

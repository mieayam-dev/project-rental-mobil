@extends('layouts.admin')

@section('title', 'Riwayat Rental - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Riwayat Rental</h1>
        <p>Daftar seluruh transaksi penyewaan mobil yang tercatat di sistem.</p>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <form method="GET" action="{{ route('admin.riwayat.index') }}" class="search-form">
            <input name="cari" value="{{ $cari }}" placeholder="Cari kode, mobil, pelanggan, status...">
            <button class="btn btn-secondary" type="submit">Cari</button>
            @if ($cari !== '')
                <a class="btn btn-secondary" href="{{ route('admin.riwayat.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="count">Jumlah transaksi: <b>{{ $riwayatList->count() }}</b></div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Rental</th>
                <th>Nama Pelanggan</th>
                <th>Mobil</th>
                <th>Tanggal Rental</th>
                <th>Tanggal Kembali</th>
                <th>Lama</th>
                <th>Pembayaran</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayatList as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $d->kode_rental }}</strong></td>
                    <td>{{ $d->pelanggan?->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $d->mobil?->nama_mobil ?? '-' }}</td>
                    <td>{{ $d->tanggal_rental?->toDateString() ?? '-' }}</td>
                    <td>{{ $d->tanggal_kembali?->toDateString() ?? '-' }}</td>
                    <td>{{ $d->lama_rental }} hari</td>
                    <td>
                        <div>{{ $d->metode_pembayaran ?? '-' }}</div>
                        @if ($d->hasBuktiPembayaran())
                            <button
                                type="button"
                                class="bukti-thumb-btn"
                                onclick="openBuktiModal(@js($d->buktiPembayaranUrl()), @js($d->kode_rental), @js($d->pelanggan?->nama_pelanggan ?? '-'), @js($d->metode_pembayaran ?? '-'), @js('Rp ' . number_format((float) $d->total_harga, 0, ',', '.')))"
                            >
                                <img src="{{ $d->buktiPembayaranUrl() }}" alt="Bukti {{ $d->kode_rental }}">
                                <span>Lihat Bukti</span>
                            </button>
                        @endif
                    </td>
                    <td>Rp {{ number_format((float) $d->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="status {{ $d->adminStatusClass() }}">{{ $d->status }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">Belum ada riwayat rental yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('modals')
<div class="bukti-modal" id="buktiModal" role="dialog" aria-modal="true" aria-labelledby="buktiModalTitle" hidden>
    <div class="bukti-modal-backdrop" onclick="closeBuktiModal()"></div>
    <div class="bukti-modal-card">
        <div class="bukti-modal-head">
            <div>
                <h3 id="buktiModalTitle">Bukti Pembayaran</h3>
                <p id="buktiModalMeta"></p>
            </div>
            <button type="button" class="bukti-modal-close" onclick="closeBuktiModal()" aria-label="Tutup">&times;</button>
        </div>
        <div class="bukti-modal-body">
            <img id="buktiModalImg" src="" alt="Screenshot bukti pembayaran">
        </div>
        <div class="bukti-modal-foot">
            <a id="buktiModalOpenTab" href="#" target="_blank" rel="noopener" class="btn btn-primary btn-small">Buka di Tab Baru</a>
            <button type="button" class="btn btn-secondary btn-small" onclick="closeBuktiModal()">Tutup</button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
function preventBackdropScroll(e) {
    var body = document.querySelector('#buktiModal .bukti-modal-body');
    if (body && body.contains(e.target) && body.scrollHeight > body.clientHeight) {
        return;
    }
    e.preventDefault();
}

function openBuktiModal(url, kode, penyewa, metode, total) {
    var modal = document.getElementById('buktiModal');
    if (!modal) return;
    document.getElementById('buktiModalTitle').innerText = 'Bukti Pembayaran - ' + kode;
    document.getElementById('buktiModalMeta').innerText = penyewa + ' | ' + metode + ' | ' + total;
    document.getElementById('buktiModalImg').src = url;
    document.getElementById('buktiModalOpenTab').href = url;
    modal.hidden = false;
    window.addEventListener('wheel', preventBackdropScroll, { passive: false });
    window.addEventListener('touchmove', preventBackdropScroll, { passive: false });
}

function closeBuktiModal() {
    var modal = document.getElementById('buktiModal');
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    document.getElementById('buktiModalImg').src = '';
    window.removeEventListener('wheel', preventBackdropScroll);
    window.removeEventListener('touchmove', preventBackdropScroll);
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeBuktiModal();
});
</script>
@endpush

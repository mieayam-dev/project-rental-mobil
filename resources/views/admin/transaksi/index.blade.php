@extends('layouts.admin')

@section('title', 'Transaksi Rental - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Transaksi Rental</h1>
        <p>Setujui permintaan sewa pelanggan dari WhatsApp dan kelola pesanan aktif maupun selesai.</p>
    </div>
</div>

@if ($totalTerlambat > 0)
    <div class="alert alert-danger">
        Ada <strong>{{ $totalTerlambat }} transaksi berjalan</strong> yang melewati batas tanggal kembali hari ini ({{ now()->format('d-m-Y') }}). Klik <strong>Kembalikan</strong> untuk mencatat pengembalian dan denda keterlambatan.
    </div>
@endif

@if ($counts['Menunggu Konfirmasi'] > 0 && $statusFilter !== 'Menunggu Konfirmasi')
    <div class="alert alert-info">
        Ada <strong>{{ $counts['Menunggu Konfirmasi'] }} permintaan sewa</strong> menunggu persetujuan manual Anda. Periksa konfirmasi WhatsApp pelanggan lalu klik <strong>Setujui</strong> atau <strong>Tolak</strong>.
    </div>
@endif

<div class="table-container">
    <div class="table-header">
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary">+ Tambah Rental</a>
        <div class="count" style="margin-bottom:0;">Menampilkan: <b>{{ $transaksiList->count() }}</b> transaksi</div>
    </div>

    @php
        $tabs = [
            '' => ['label' => 'Semua', 'count' => $counts['Semua']],
            'Menunggu Konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'count' => $counts['Menunggu Konfirmasi']],
            'Berjalan' => ['label' => 'Berjalan', 'count' => $counts['Berjalan']],
            'Selesai' => ['label' => 'Selesai', 'count' => $counts['Selesai']],
            'Ditolak' => ['label' => 'Ditolak', 'count' => $counts['Ditolak']],
        ];
    @endphp
    <div class="filter-tabs">
        @foreach ($tabs as $val => $tab)
            @php
                $href = $val === '' ? route('admin.transaksi.index') : route('admin.transaksi.index', ['status' => $val]);
                $isActive = $statusFilter === $val;
            @endphp
            <a href="{{ $href }}" class="filter-tab {{ $isActive ? 'active' : '' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="tab-count">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Rental</th>
                <th>Mobil</th>
                <th>Pelanggan</th>
                <th>Jadwal</th>
                <th>Pembayaran</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksiList as $index => $data)
                @php $waPelanggan = $data->pelanggan?->waNumber() ?? ''; @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $data->kode_rental }}</strong></td>
                    <td>
                        {{ $data->mobil?->nama_mobil ?? '-' }}
                        <div style="font-size:11.5px; color:var(--muted);">{{ $data->mobil?->no_plat ?? '-' }}</div>
                    </td>
                    <td>
                        {{ $data->pelanggan?->nama_pelanggan ?? '-' }}
                        @if ($waPelanggan !== '')
                            <div>
                                <a class="wa-mini-link" href="https://wa.me/{{ $waPelanggan }}" target="_blank" rel="noopener">WA: {{ $data->pelanggan?->no_telepon }}</a>
                            </div>
                        @endif
                    </td>
                    <td>
                        {{ $data->tanggal_rental?->format('d-m-Y') }} &rarr; {{ $data->tanggal_kembali?->format('d-m-Y') }}
                        <div style="font-size:11.5px; color:var(--muted);">{{ $data->lama_rental }} hari</div>
                        @if ($data->isTerlambat())
                            <div style="font-size:11px; color:var(--err-ink); font-weight:600; margin-top:2px;">
                                Est. denda: Rp {{ number_format($data->estimasiDendaKeterlambatan(), 0, ',', '.') }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div>{{ $data->metode_pembayaran ?? '-' }}</div>
                        <div style="font-size:11.5px; color:var(--muted);">{{ $data->layanan_pengambilan ?? 'Ambil di Showroom' }}</div>
                        @if ($data->hasBuktiPembayaran())
                            <button
                                type="button"
                                class="bukti-thumb-btn"
                                onclick="openBuktiModal(@js($data->buktiPembayaranUrl()), @js($data->kode_rental), @js($data->pelanggan?->nama_pelanggan ?? '-'), @js($data->metode_pembayaran ?? '-'), @js('Rp ' . number_format((float) $data->total_harga, 0, ',', '.')))"
                            >
                                <img src="{{ $data->buktiPembayaranUrl() }}" alt="Bukti {{ $data->kode_rental }}">
                                <span>Lihat Bukti</span>
                            </button>
                        @else
                            <div class="bukti-empty">Belum ada bukti</div>
                        @endif
                        @if (! empty($data->catatan_pelanggan))
                            <div style="font-size:11px; color:var(--ink-soft); margin-top:2px;">Catatan: {{ $data->catatan_pelanggan }}</div>
                        @endif
                    </td>
                    <td><strong>Rp {{ number_format((float) $data->total_harga, 0, ',', '.') }}</strong></td>
                    <td>
                        <div class="status-stack">
                            <span class="status {{ $data->adminStatusClass() }}">{{ $data->status }}</span>
                            @if ($data->isTerlambat())
                                <span class="status-sub-badge is-overdue">Terlambat {{ $data->hariTerlambat() }} hari</span>
                            @elseif ($data->isPendingKadaluarsa())
                                <span class="status-sub-badge is-expired">Lewat tanggal sewa</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="aksi">
                            @if ($data->status === 'Menunggu Konfirmasi')
                                <form action="{{ route('admin.transaksi.konfirmasi', $data) }}" method="POST" onsubmit="return confirm('Setujui permintaan sewa {{ $data->kode_rental }}? Status mobil akan berubah menjadi Disewa.')">
                                    @csrf
                                    <input type="hidden" name="aksi" value="setujui">
                                    <button type="submit" class="btn btn-success btn-small">Setujui</button>
                                </form>
                                <form action="{{ route('admin.transaksi.konfirmasi', $data) }}" method="POST" onsubmit="return confirm('Tolak permintaan sewa {{ $data->kode_rental }}?')">
                                    @csrf
                                    <input type="hidden" name="aksi" value="tolak">
                                    <button type="submit" class="btn btn-danger btn-small">Tolak</button>
                                </form>
                            @elseif ($data->status === 'Berjalan')
                                <a href="{{ route('admin.pengembalian.create', ['id_rental' => $data->id_rental]) }}" class="btn btn-success btn-small">Kembalikan</a>
                            @endif

                            <a href="{{ route('admin.transaksi.edit', $data) }}" class="btn btn-warning btn-small">Edit</a>

                            @if ($data->status !== 'Menunggu Konfirmasi')
                                <form action="{{ route('admin.transaksi.destroy', $data) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty">Belum ada transaksi rental untuk filter ini.</td>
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

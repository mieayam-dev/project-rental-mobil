@extends('layouts.pelanggan')

@section('title', 'Riwayat Rental | Rental Mobil')

@section('content')
<section class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Riwayat Rental</h1>
            <p>Daftar pengajuan dan transaksi penyewaan atas nama <strong>{{ $pelanggan->nama_pelanggan }}</strong>.</p>
        </div>
        <a href="{{ route('pelanggan.mobil') }}" class="btn btn-gold btn-sm">Sewa Mobil Baru</a>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Rental</th>
                        <th>Mobil</th>
                        <th>Jadwal Sewa</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiList as $t)
                        <tr>
                            <td><strong>{{ $t->kode_rental }}</strong></td>
                            <td>
                                {{ $t->mobil?->nama_mobil ?? '-' }}
                                <div style="font-size:11.5px; color:var(--muted);">{{ $t->mobil?->no_plat ?? '-' }}</div>
                            </td>
                            <td>
                                {{ $t->tanggal_rental?->format('d-m-Y') }} &rarr; {{ $t->tanggal_kembali?->format('d-m-Y') }}
                                <div style="font-size:11.5px; color:var(--muted);">{{ $t->lama_rental }} hari &middot; {{ $t->layanan_pengambilan ?? 'Ambil di Showroom' }}</div>
                            </td>
                            <td>
                                <div>{{ $t->metode_pembayaran ?? '-' }}</div>
                                @if ($t->hasBuktiPembayaran())
                                    <div style="font-size:11.5px; color:var(--ok-ink); font-weight:500;">Bukti terunggah</div>
                                @endif
                            </td>
                            <td><strong>Rp {{ number_format((float) $t->total_harga, 0, ',', '.') }}</strong></td>
                            <td>
                                <div style="display:flex; flex-direction:column; align-items:flex-start; gap:4px;">
                                    <span class="badge {{ $t->pelangganBadgeClass() }}">{{ $t->status }}</span>
                                    @if ($t->isTerlambat())
                                        <span class="badge badge-err">Terlambat {{ $t->hariTerlambat() }} hari</span>
                                    @elseif ($t->isPendingKadaluarsa())
                                        <span class="badge badge-muted">Lewat tanggal sewa</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if ($t->status === 'Menunggu Konfirmasi')
                                    <a href="{{ route('pelanggan.konfirmasi', ['kode' => $t->kode_rental]) }}" class="btn btn-wa btn-sm">Konfirmasi WA</a>
                                @else
                                    <a href="{{ route('pelanggan.konfirmasi', ['kode' => $t->kode_rental]) }}" class="btn btn-outline btn-sm">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <p>Belum ada riwayat rental untuk akun ini.</p>
                                <a href="{{ route('pelanggan.mobil') }}" class="btn btn-gold btn-sm">Lihat Daftar Mobil</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@extends('layouts.admin')

@section('title', 'Dashboard - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan status armada dan akses cepat pengelolaan Rental Mobil.</p>
    </div>
    <div class="realtime-clock" id="adminRealtimeClock" aria-live="off">
        {{ now()->translatedFormat('d M Y, H:i:s') }} WIB
    </div>
</div>

@if ($totalTerlambat > 0)
    <div class="alert alert-danger" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
        <span>Ada <strong>{{ $totalTerlambat }} transaksi berjalan</strong> yang sudah melewati batas tanggal kembali.</span>
        <a href="{{ route('admin.transaksi.index', ['status' => 'Berjalan']) }}" class="btn btn-danger btn-small">Cek Keterlambatan</a>
    </div>
@endif

<div class="dashboard-cards cols-4">
    <div class="dashboard-card">
        <div>
            <div class="dashboard-card-label">Total Armada Mobil</div>
            <div class="dashboard-card-number">{{ $totalMobil }}</div>
        </div>
        <div class="stat-icon gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/><path d="M5 12h14"/></svg>
        </div>
    </div>

    <div class="dashboard-card">
        <div>
            <div class="dashboard-card-label">Mobil Tersedia</div>
            <div class="dashboard-card-number">{{ $totalTersedia }}</div>
        </div>
        <div class="stat-icon ok">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
    </div>

    <div class="dashboard-card">
        <div>
            <div class="dashboard-card-label">Mobil Sedang Disewa</div>
            <div class="dashboard-card-number">{{ $totalDisewa }}</div>
        </div>
        <div class="stat-icon warn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
    </div>

    <a href="{{ route('admin.transaksi.index', ['status' => 'Menunggu Konfirmasi']) }}" class="dashboard-card dashboard-card-link">
        <div>
            <div class="dashboard-card-label">Menunggu Konfirmasi</div>
            <div class="dashboard-card-number">{{ $totalPending }}</div>
        </div>
        <div class="stat-icon info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
        </div>
    </a>
</div>

<div class="welcome-box">
    <h2>Selamat Datang di Sistem Informasi Rental Mobil</h2>
    <p>Pilih modul di bawah ini untuk mengelola data kendaraan, pelanggan, transaksi, maupun pengembalian.</p>

    <div class="quick-grid">
        <a href="{{ route('admin.mobil.index') }}" class="quick-tile">
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
            </div>
            <div>
                <strong>Data Mobil</strong>
                <span>Tambah, ubah, dan pantau ketersediaan unit</span>
            </div>
        </a>

        <a href="{{ route('admin.pelanggan.index') }}" class="quick-tile">
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </div>
            <div>
                <strong>Data Pelanggan</strong>
                <span>Kelola informasi dan identitas penyewa</span>
            </div>
        </a>

        <a href="{{ route('admin.transaksi.index') }}" class="quick-tile">
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div>
                <strong>Transaksi Rental</strong>
                <span>Catat dan kelola pesanan penyewaan</span>
            </div>
        </a>

        <a href="{{ route('admin.pengembalian.index') }}" class="quick-tile">
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
            </div>
            <div>
                <strong>Pengembalian Mobil</strong>
                <span>Catat kondisi mobil kembali dan denda</span>
            </div>
        </a>

        <a href="{{ route('admin.riwayat.index') }}" class="quick-tile">
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
                <strong>Riwayat Rental</strong>
                <span>Lihat arsip seluruh transaksi tercatat</span>
            </div>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var el = document.getElementById('adminRealtimeClock');
    if (!el) return;
    function updateClock() {
        var now = new Date();
        var tgl = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        }).format(now);
        var jam = now.toLocaleTimeString('id-ID', { hour12: false });
        el.innerText = tgl + ' | ' + jam + ' WIB';
    }
    updateClock();
    setInterval(updateClock, 1000);
})();
</script>
@endpush

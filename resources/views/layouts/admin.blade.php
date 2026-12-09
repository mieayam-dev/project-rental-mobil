<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Rental Mobil')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ @filemtime(public_path('assets/css/admin.css')) ?: 1 }}">
    <style>
        .sidebar-logout-form { margin: 0; }
        .sidebar-logout-btn {
            width: 100%;
            background: transparent;
            border: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-soft);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius);
            cursor: pointer;
            text-align: left;
            transition: background 0.16s ease, color 0.16s ease;
        }
        .sidebar-logout-btn:hover {
            background: var(--err-bg);
            color: var(--err-ink);
        }
        .aksi form { display: inline; margin: 0; }
    </style>
    @stack('head')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand"><span>Rental</span> Mobil</a>
        <span class="sidebar-role">Admin Panel</span>
    </div>
    <nav class="sidebar-menu">
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.mobil.index') }}" class="{{ request()->routeIs('admin.mobil.*') ? 'active' : '' }}">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/><path d="M5 12h14"/></svg></span>
            <span>Data Mobil</span>
        </a>
        <a href="{{ route('admin.pelanggan.index') }}" class="{{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span>Data Pelanggan</span>
        </a>
        <a href="{{ route('admin.transaksi.index') }}" class="{{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg></span>
            <span>Transaksi Rental</span>
            @if (($pendingCount ?? 0) > 0)
                <span class="sidebar-badge" title="Menunggu konfirmasi">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.pengembalian.index') }}" class="{{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg></span>
            <span>Pengembalian Mobil</span>
        </a>
        <a href="{{ route('admin.riwayat.index') }}" class="{{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
            <span>Riwayat Rental</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="{{ route('pelanggan.beranda') }}" target="_blank" style="margin-bottom:4px;">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></span>
            <span>Lihat Halaman Pelanggan</span>
        </a>
        <form action="{{ route('admin.logout') }}" method="POST" class="sidebar-logout-form">
            @csrf
            <button type="submit" class="sidebar-logout-btn">
                <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                <span>Logout ({{ auth('admin')->user()?->username }})</span>
            </button>
        </form>
    </div>
</aside>

<div class="page-progress" id="pageProgress" aria-hidden="true"></div>

<main class="main-content">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @yield('content')
</main>

@stack('modals')

<script>
(function () {
    if (window.__rmAdminTransitionReady) return;
    window.__rmAdminTransitionReady = true;

    window.addEventListener('pageshow', function () {
        document.body.classList.remove('is-leaving');
        var bar = document.getElementById('pageProgress');
        if (bar) { bar.style.width = '0'; bar.style.opacity = '0'; }
    });

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var a = e.target.closest('a[href]');
        if (!a) return;
        if (a.target === '_blank' || a.hasAttribute('download') || a.getAttribute('onclick')) return;

        var href = a.getAttribute('href');
        if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;

        var dest;
        try { dest = new URL(a.href, window.location.href); } catch (err) { return; }
        if (dest.origin !== window.location.origin) return;

        e.preventDefault();
        var bar = document.getElementById('pageProgress');
        if (bar) {
            bar.style.opacity = '1';
            bar.style.width = '78%';
        }
        document.body.classList.add('is-leaving');
        setTimeout(function () {
            window.location.href = dest.href;
        }, 140);
    });
})();
</script>
@stack('scripts')
</body>
</html>

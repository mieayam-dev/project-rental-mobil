<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Rental Mobil')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/pelanggan.css') }}?v={{ @filemtime(public_path('assets/css/pelanggan.css')) ?: 1 }}">
    <style>
        .inline-logout-form { display: inline; margin: 0; }
        .inline-logout-form button { font-family: inherit; cursor: pointer; }
    </style>
    @stack('head')
</head>
<body>

@php
    $pelangganUser = auth('pelanggan')->user();
    $tentangUrl = request()->routeIs('pelanggan.beranda') ? '#keunggulan' : route('pelanggan.beranda') . '#keunggulan';
@endphp

<header class="site-nav">
    <div class="nav-inner">
        <a href="{{ route('pelanggan.beranda') }}" class="brand-wordmark"><span>Rental</span> Mobil</a>
        <nav class="nav-center">
            <a href="{{ route('pelanggan.beranda') }}" class="{{ request()->routeIs('pelanggan.beranda') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('pelanggan.mobil') }}" class="{{ request()->routeIs('pelanggan.mobil', 'pelanggan.sewa*') ? 'active' : '' }}">Daftar Mobil</a>
            @if ($pelangganUser)
                <a href="{{ route('pelanggan.riwayat') }}" class="{{ request()->routeIs('pelanggan.riwayat', 'pelanggan.konfirmasi') ? 'active' : '' }}">Riwayat</a>
            @endif
            <a href="{{ $tentangUrl }}">Tentang Kami</a>
        </nav>
        <div class="nav-right">
            @if ($pelangganUser)
                <span class="nav-user">{{ $pelangganUser->nama_pelanggan }}</span>
                <form action="{{ route('pelanggan.logout') }}" method="POST" class="inline-logout-form">
                    @csrf
                    <button type="submit" class="btn btn-gold btn-sm">Keluar</button>
                </form>
            @else
                <a href="{{ route('pelanggan.login') }}" class="nav-text-link">Masuk</a>
                <a href="{{ route('pelanggan.register') }}" class="btn btn-gold btn-sm">Daftar</a>
            @endif
        </div>
    </div>
    @if (request()->routeIs('pelanggan.beranda'))
        <span class="home-scroll-progress" aria-hidden="true"></span>
    @endif
</header>

<div class="page-progress" id="pageProgress" aria-hidden="true"></div>

@yield('content')

@unless (View::hasSection('hide_footer'))
<footer class="site-footer">
    <div class="footer-inner">
        <div>&copy; {{ date('Y') }} <strong>{{ config('rental.business_name', 'Rental Mobil') }}</strong>. Seluruh hak cipta dilindungi.</div>
    </div>
</footer>
@endunless

<nav class="mobile-bottom-nav" aria-label="Navigasi utama mobile">
    <a href="{{ route('pelanggan.beranda') }}" class="{{ request()->routeIs('pelanggan.beranda') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/></svg>
        <span>Beranda</span>
    </a>
    <a href="{{ route('pelanggan.mobil') }}" class="{{ request()->routeIs('pelanggan.mobil', 'pelanggan.sewa*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/><path d="M5 12h14"/></svg>
        <span>Mobil</span>
    </a>
    @if ($pelangganUser)
        <a href="{{ route('pelanggan.riwayat') }}" class="{{ request()->routeIs('pelanggan.riwayat', 'pelanggan.konfirmasi') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg>
            <span>Riwayat</span>
        </a>
    @else
        <a href="{{ route('pelanggan.login') }}" class="{{ request()->routeIs('pelanggan.login', 'pelanggan.register') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Masuk</span>
        </a>
    @endif
    <a href="{{ $tentangUrl }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
        <span>Tentang</span>
    </a>
</nav>

<script>
(function () {
    if (window.__rmTransitionReady) return;
    window.__rmTransitionReady = true;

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
        if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash) return;

        e.preventDefault();
        var bar = document.getElementById('pageProgress');
        if (bar) {
            bar.style.opacity = '1';
            bar.style.width = '78%';
        }
        document.body.classList.add('is-leaving');
        setTimeout(function () {
            window.location.href = dest.href;
        }, 160);
    });
})();
</script>
@stack('scripts')
</body>
</html>

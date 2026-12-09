@extends('layouts.pelanggan')

@section('title', 'Rental Mobil | Temukan Mobil Terbaikmu')

@section('content')
<main class="stack-stage topstack-runway" id="topstackRunway">
    <div class="topstack-viewport" id="topstackViewport">
        {{-- Slide 1: Hero --}}
        <div class="stack-slot topstack-slide" data-slide-index="0" style="--stack-index: 1;">
            <section class="hero-wrap stack-sheet stack-sheet--hero">
                <div class="hero-blob" aria-hidden="true"></div>
                <div class="hero-inner">
                    <div class="hero-copy">
                        <h1 data-reveal="down" style="--reveal-delay: 40ms;">Temukan Mobil Terbaikmu</h1>
                        <p data-reveal="down" style="--reveal-delay: 140ms;">Pilih kendaraan nyaman untuk perjalanan keluarga, kebutuhan bisnis, maupun liburan dengan proses sewa yang ringkas dan harga transparan.</p>
                        <div data-reveal="down" style="--reveal-delay: 230ms;">
                            <a href="{{ route('pelanggan.mobil') }}" class="btn btn-gold">Cari Mobil</a>
                        </div>
                    </div>
                    <div class="hero-visual">
                        <img class="hero-car-img" src="{{ $heroImg }}" alt="Mobil unggulan Rental Mobil" width="560" height="360" fetchpriority="high" decoding="async">
                    </div>
                </div>
            </section>
        </div>

        {{-- Slide 2: Sewa Mobil Sekarang (Quick Booking) --}}
        <div class="stack-slot topstack-slide" data-slide-index="1" style="--stack-index: 2;">
            <section class="section stack-sheet stack-sheet--soft">
                <div class="container">
                    <div class="booking-grid">
                        <div class="booking-visual" data-pull-car>
                            <div class="booking-circle" aria-hidden="true"></div>
                            <div class="booking-car-stage">
                                <img id="booking_car_img" class="is-studio" src="{{ $defaultPreviewImg }}" alt="Pratinjau mobil pilihan" width="460" height="280" decoding="async">
                            </div>
                            <div id="booking_car_caption" class="booking-caption" aria-live="polite"></div>
                        </div>
                        <div class="booking-card">
                            <h3>Sewa Mobil Sekarang</h3>
                            <form action="{{ route('pelanggan.sewa.quick') }}" method="GET">
                                <div class="field">
                                    <label for="quick_id">Pilih Mobil</label>
                                    <select name="id" id="quick_id" required>
                                        <option value="" data-img="{{ $defaultPreviewImg }}" data-studio="1" data-name="" data-meta="">-- Pilih mobil tersedia --</option>
                                        @foreach ($mobilSelect as $opt)
                                            @php $optFoto = $opt->fotoInfo(); @endphp
                                            <option
                                                value="{{ $opt->id_mobil }}"
                                                data-img="{{ $optFoto['src'] }}"
                                                data-studio="{{ $optFoto['studio'] ? '1' : '0' }}"
                                                data-name="{{ $opt->nama_mobil }}"
                                                data-meta="{{ $opt->jenis }}"
                                            >
                                                {{ $opt->nama_mobil }} - Rp {{ number_format((float) $opt->harga_sewa, 0, ',', '.') }}/hari
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <label for="quick_tgl_rental">Tanggal Rental</label>
                                    <input type="date" id="quick_tgl_rental" name="tgl_rental" min="{{ $today }}" value="{{ $today }}" required>
                                </div>
                                <div class="field">
                                    <label for="quick_tgl_kembali">Tanggal Kembali</label>
                                    <input type="date" id="quick_tgl_kembali" name="tgl_kembali" min="{{ $tomorrow }}" value="{{ $tomorrow }}" required>
                                </div>
                                <div class="btn-submit-wrap">
                                    <button type="submit" class="btn btn-gold">Lanjutkan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Slide 3: Pilih Mobil Terbaik (Daftar Mobil + Filter Kategori) --}}
        <div class="stack-slot topstack-slide stack-slot--catalog" data-slide-index="2" style="--stack-index: 3;">
            <section class="section stack-sheet stack-sheet--white">
                <div class="topstack-scroll-inner" id="catalogScrollInner">
                    <div class="container">
                        <div class="section-title-center">
                            <h2>Pilih Mobil Terbaik</h2>
                            <p>Armada tersedia yang siap menemani perjalanan Anda hari ini.</p>
                        </div>

                        @if ($mobil->isEmpty())
                            <div class="panel-card empty-state">
                                <p>Saat ini seluruh unit sedang disewa. Silakan cek daftar armada secara berkala.</p>
                                <a href="{{ route('pelanggan.mobil') }}" class="btn btn-gold">Lihat Daftar Armada</a>
                            </div>
                        @else
                            @php
                                $katIcons = [
                                    'mpv' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16v-4l2-5h12l3 5v4H3z"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>',
                                    'suv' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 15v-3l3-5h11l4 4v4H2z"/><circle cx="6.5" cy="16.5" r="2"/><circle cx="17.5" cy="16.5" r="2"/></svg>',
                                    'hatchback' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 16v-3l2-5h9l4 4v4H4z"/><circle cx="7.5" cy="16.5" r="2"/><circle cx="16.5" cy="16.5" r="2"/></svg>',
                                    'sedan' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 16v-2l3-1 3-5h8l3 5 3 1v2H2z"/><circle cx="6.5" cy="16.5" r="2"/><circle cx="17.5" cy="16.5" r="2"/></svg>',
                                    'luxury' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 16v-3l2-5h8l3 5v3H5z"/><circle cx="8" cy="16.5" r="2"/><circle cx="16" cy="16.5" r="2"/></svg>',
                                    'city car' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 16v-3l2-5h8l3 5v3H5z"/><circle cx="8" cy="16.5" r="2"/><circle cx="16" cy="16.5" r="2"/></svg>',
                                    'pickup' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 16v-4h10V8h5l4 4v4H2z"/><circle cx="6.5" cy="16.5" r="2"/><circle cx="17.5" cy="16.5" r="2"/></svg>',
                                ];
                                $defaultKatIcon = $katIcons['mpv'];
                            @endphp
                            <div class="catalog-filter-chips" role="group" aria-label="Filter kategori mobil">
                                <button type="button" class="category-chip active" data-kat-filter="all" aria-pressed="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                    <span>Semua</span>
                                </button>
                                @foreach ($kategoriChips as $kat)
                                    @php $katKey = strtolower($kat); @endphp
                                    <button type="button" class="category-chip" data-kat-filter="{{ $katKey }}" aria-pressed="false">
                                        {!! $katIcons[$katKey] ?? $defaultKatIcon !!}
                                        <span>{{ $kat }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="car-grid" id="homeCarGrid">
                                @foreach ($mobil as $idx => $m)
                                    @php $foto = $m->fotoInfo(); @endphp
                                    <article
                                        class="car-card {{ $idx >= 8 ? 'is-hidden' : '' }}"
                                        data-jenis="{{ strtolower($m->jenis) }}"
                                        data-default-visible="{{ $idx < 8 ? '1' : '0' }}"
                                        style="--reveal-delay: {{ ($idx % 4) * 65 }}ms;"
                                    >
                                        <div class="car-thumb {{ $foto['studio'] ? 'is-studio' : 'is-photo' }}">
                                            <img src="{{ $foto['src'] }}" alt="Foto {{ $m->nama_mobil }}" width="320" height="190" loading="lazy" decoding="async">
                                        </div>
                                        <div class="car-body">
                                            <h3 class="car-name">{{ $m->nama_mobil }}</h3>
                                            <div class="car-meta">{{ $m->jenis }} &middot; {{ $m->no_plat }}</div>
                                            <div class="car-footer">
                                                <div class="car-price">Rp {{ number_format((float) $m->harga_sewa, 0, ',', '.') }}<span>/hari</span></div>
                                                <a href="{{ route('pelanggan.sewa.create', $m) }}" class="car-link">Sewa Sekarang</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <div class="catalog-more">
                                <a href="{{ route('pelanggan.mobil') }}" class="btn btn-outline">Lihat Semua Mobil</a>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>

        {{-- Slide 4: Tentang Kami / Keunggulan Kami --}}
        <div id="keunggulan" class="stack-slot topstack-slide stack-slot--about" data-slide-index="3" style="--stack-index: 4;">
            <section class="section stack-sheet stack-sheet--cream">
                <div class="container">
                    <div class="section-title-center">
                        <h2>Tentang Kami</h2>
                        <p>Layanan sewa mobil yang praktis, aman, dan dapat diandalkan.</p>
                    </div>
                    <div class="features-grid">
                        <div class="feature-item">
                            <div class="feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M9 16l2 2 4-4"/></svg>
                            </div>
                            <h3>Pemesanan Mudah</h3>
                            <p>Pilih armada dan tentukan tanggal sewa langsung secara online dalam beberapa langkah.</p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                            </div>
                            <h3>Armada Terawat</h3>
                            <p>Seluruh unit selalu melalui pemeriksaan rutin agar perjalanan Anda tetap tenang dan nyaman.</p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/></svg>
                            </div>
                            <h3>Harga Transparan</h3>
                            <p>Tarif harian jelas sejak awal tanpa biaya tersembunyi dengan rincian transaksi yang rapi.</p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3z"/><path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                            </div>
                            <h3>Dukungan Cepat</h3>
                            <p>Tim kami siap membantu mulai dari pemilihan unit hingga proses pengembalian kendaraan.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    // 1. Quick booking car switcher (drops down from above)
    var select = document.getElementById('quick_id');
    var img = document.getElementById('booking_car_img');
    var caption = document.getElementById('booking_car_caption');
    if (select && img) {
        function updatePreview() {
            var opt = select.options[select.selectedIndex];
            if (!opt) return;

            var src = opt.getAttribute('data-img') || @json($defaultPreviewImg);
            var isStudio = opt.getAttribute('data-studio') === '1';
            var name = opt.getAttribute('data-name') || '';
            var meta = opt.getAttribute('data-meta') || '';

            img.classList.add('is-switching');
            setTimeout(function () {
                img.src = src;
                img.alt = name ? ('Pratinjau ' + name) : 'Pratinjau mobil pilihan';
                img.classList.toggle('is-studio', isStudio);
                img.classList.toggle('is-photo', !isStudio);
                window.requestAnimationFrame(function () {
                    img.classList.remove('is-switching');
                });
            }, 220);

            if (caption) {
                if (name) {
                    caption.innerHTML = '<strong></strong><span></span>';
                    caption.querySelector('strong').textContent = name;
                    caption.querySelector('span').textContent = meta;
                    caption.classList.add('is-visible');
                } else {
                    caption.classList.remove('is-visible');
                    caption.innerHTML = '';
                }
            }
        }

        select.addEventListener('change', updatePreview);
    }

    // 2. Top-Down Sticky Stacking Engine (each slide drops smoothly FROM THE TOP)
    var runway = document.getElementById('topstackRunway');
    var viewport = document.getElementById('topstackViewport');
    var slides = Array.prototype.slice.call(document.querySelectorAll('.topstack-slide'));
    var catalogInner = document.getElementById('catalogScrollInner');
    var pullCar = document.querySelector('[data-pull-car]');

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var desktopMQ = window.matchMedia && window.matchMedia('(min-width: 901px) and (min-height: 681px)');

    var navHeight = 82;
    var stepPx = 760;
    var extraCatalogPx = 0;
    var metrics = { s1End: 760, s2End: 1520, catEnd: 1520, s3End: 2280 };

    var cur = { p1: 0, p2: 0, cat: 0, p3: 0 };
    var tgt = { p1: 0, p2: 0, cat: 0, p3: 0 };
    var hasInitialized = false;
    var rafId = null;

    function isDesktopStack() {
        if (reducedMotion) return false;
        return desktopMQ ? desktopMQ.matches : (window.innerWidth > 900 && window.innerHeight > 680);
    }

    function layoutRunway() {
        if (!runway || !viewport) return;

        if (!isDesktopStack()) {
            document.documentElement.classList.remove('is-topstack');
            runway.style.height = '';
            slides.forEach(function (sl) {
                sl.style.removeProperty('--slide-enter');
                sl.style.removeProperty('--slide-cover');
                sl.style.pointerEvents = '';
            });
            if (catalogInner) {
                catalogInner.style.transform = '';
            }
            if (pullCar) {
                pullCar.style.setProperty('--pull-progress', '1');
            }
            return;
        }

        document.documentElement.classList.add('is-topstack');
        var viewH = Math.max(window.innerHeight - navHeight, 480);
        stepPx = Math.round(viewH * 0.92);

        extraCatalogPx = 0;
        if (catalogInner) {
            var contentH = catalogInner.scrollHeight + 120;
            extraCatalogPx = Math.max(0, contentH - viewH);
        }

        metrics.s1End = stepPx;
        metrics.s2End = metrics.s1End + stepPx;
        metrics.catEnd = metrics.s2End + extraCatalogPx;
        metrics.s3End = metrics.catEnd + stepPx;

        runway.style.height = (viewH + metrics.s3End) + 'px';
        computeTargets();
        if (!hasInitialized) {
            hasInitialized = true;
            cur.p1 = tgt.p1;
            cur.p2 = tgt.p2;
            cur.cat = tgt.cat;
            cur.p3 = tgt.p3;
            applyState();
        } else if (!rafId) {
            rafId = window.requestAnimationFrame(tick);
        }
    }

    function clamp01(v) {
        return v < 0 ? 0 : (v > 1 ? 1 : v);
    }

    function computeTargets() {
        if (!isDesktopStack() || !runway) return;
        var scrolled = Math.max(0, -runway.getBoundingClientRect().top + navHeight);

        tgt.p1 = clamp01(scrolled / metrics.s1End);
        tgt.p2 = clamp01((scrolled - metrics.s1End) / stepPx);
        tgt.cat = extraCatalogPx > 0
            ? clamp01((scrolled - metrics.s2End) / extraCatalogPx) * extraCatalogPx
            : 0;
        tgt.p3 = clamp01((scrolled - metrics.catEnd) / stepPx);
    }

    function applyState() {
        if (!slides.length) return;

        // Slide 0 (Hero): stays at 0, recedes as Slide 1 drops from top
        slides[0].style.setProperty('--slide-enter', '1');
        slides[0].style.setProperty('--slide-cover', cur.p1.toFixed(4));
        slides[0].style.pointerEvents = cur.p1 < 0.5 ? 'auto' : 'none';

        // Slide 1 (Sewa Mobil Sekarang): drops from top (-100% -> 0), recedes as Slide 2 drops
        if (slides[1]) {
            slides[1].style.setProperty('--slide-enter', cur.p1.toFixed(4));
            slides[1].style.setProperty('--slide-cover', cur.p2.toFixed(4));
            slides[1].style.pointerEvents = (cur.p1 >= 0.5 && cur.p2 < 0.5) ? 'auto' : 'none';
        }
        if (pullCar) {
            pullCar.style.setProperty('--pull-progress', cur.p1.toFixed(4));
        }

        // Slide 2 (Pilih Mobil Terbaik): drops from top (-100% -> 0), scrolls internal catalog, recedes as Slide 3 drops
        if (slides[2]) {
            slides[2].style.setProperty('--slide-enter', cur.p2.toFixed(4));
            slides[2].style.setProperty('--slide-cover', cur.p3.toFixed(4));
            slides[2].style.pointerEvents = (cur.p2 >= 0.5 && cur.p3 < 0.5) ? 'auto' : 'none';
        }
        if (catalogInner) {
            catalogInner.style.transform = 'translate3d(0, ' + (-cur.cat).toFixed(2) + 'px, 0)';
        }

        // Slide 3 (Tentang Kami): drops from top (-100% -> 0)
        if (slides[3]) {
            slides[3].style.setProperty('--slide-enter', cur.p3.toFixed(4));
            slides[3].style.setProperty('--slide-cover', '0');
            slides[3].style.pointerEvents = cur.p3 >= 0.5 ? 'auto' : 'none';
        }
    }

    function tick() {
        if (!isDesktopStack()) {
            rafId = null;
            return;
        }

        var ease = 0.11;
        var moving = false;

        ['p1', 'p2', 'p3'].forEach(function (k) {
            var d = tgt[k] - cur[k];
            if (Math.abs(d) > 0.0005) {
                cur[k] += d * ease;
                moving = true;
            } else {
                cur[k] = tgt[k];
            }
        });

        var dc = tgt.cat - cur.cat;
        if (Math.abs(dc) > 0.4) {
            cur.cat += dc * 0.14;
            moving = true;
        } else {
            cur.cat = tgt.cat;
        }

        applyState();

        if (moving) {
            rafId = window.requestAnimationFrame(tick);
        } else {
            rafId = null;
        }
    }

    function onScroll() {
        if (!isDesktopStack()) return;
        computeTargets();
        if (!rafId) rafId = window.requestAnimationFrame(tick);
    }

    // Smooth anchor jump for "Tentang Kami" (#keunggulan) in desktop topstack mode
    function scrollToTentang(smooth) {
        if (!isDesktopStack() || !runway) return false;
        var runwayTop = runway.getBoundingClientRect().top + window.scrollY;
        var targetY = runwayTop - navHeight + metrics.s3End;
        window.scrollTo({ top: targetY, behavior: smooth ? 'smooth' : 'auto' });
        return true;
    }

    document.addEventListener('click', function (e) {
        var link = e.target.closest('a[href*="#keunggulan"]');
        if (!link) return;
        if (isDesktopStack()) {
            e.preventDefault();
            scrollToTentang(true);
            if (history.replaceState) {
                history.replaceState(null, '', '#keunggulan');
            }
        }
    });

    // 3. Instant category filter chips on Beranda catalog
    var filterButtons = Array.prototype.slice.call(document.querySelectorAll('[data-kat-filter]'));
    var homeCards = Array.prototype.slice.call(document.querySelectorAll('#homeCarGrid .car-card'));
    if (filterButtons.length && homeCards.length) {
        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetKat = btn.getAttribute('data-kat-filter');

                filterButtons.forEach(function (b) {
                    var active = b === btn;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                homeCards.forEach(function (card) {
                    var match = targetKat === 'all'
                        ? card.getAttribute('data-default-visible') === '1'
                        : card.getAttribute('data-jenis') === targetKat;

                    card.classList.toggle('is-hidden', !match);
                    if (match) {
                        card.classList.remove('card-filter-drop');
                        void card.offsetWidth;
                        card.classList.add('card-filter-drop');
                    }
                });

                // Recalculate catalog runway height cleanly when filtered count changes
                layoutRunway();
            });
        });
    }

    // 4. Hero entrance reveal
    if (!reducedMotion) {
        document.documentElement.classList.add('js-reveal');
        window.requestAnimationFrame(function () {
            window.requestAnimationFrame(function () {
                var heroEls = document.querySelectorAll('.stack-sheet--hero [data-reveal]');
                for (var k = 0; k < heroEls.length; k++) {
                    heroEls[k].classList.add('is-inview');
                }
            });
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', layoutRunway, { passive: true });
    window.addEventListener('load', layoutRunway);

    layoutRunway();
    if (window.location.hash === '#keunggulan') {
        setTimeout(function () { scrollToTentang(false); }, 60);
    }
})();
</script>
@endpush

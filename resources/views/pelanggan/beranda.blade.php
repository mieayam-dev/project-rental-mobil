@extends('layouts.pelanggan')

@section('title', 'Rental Mobil | Temukan Mobil Terbaikmu')

@section('content')
<main class="stack-stage">
    {{-- Slide 1: Hero --}}
    <div class="stack-slot stack-slot--hero">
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
    <div class="stack-slot stack-slot--booking">
        <section class="section stack-sheet stack-sheet--soft">
            <div class="container">
                <div class="booking-grid">
                    <div class="booking-visual">
                        <div class="booking-circle" aria-hidden="true"></div>
                        <div class="booking-car-stage">
                            <img id="booking_car_img" class="is-studio" src="{{ $defaultPreviewImg }}" alt="Pratinjau mobil pilihan" width="460" height="280" decoding="async">
                        </div>
                        <div id="booking_car_caption" class="booking-caption" aria-live="polite"></div>
                    </div>
                    <div class="booking-card" data-reveal>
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
    <div class="stack-slot stack-slot--catalog">
        <section class="section stack-sheet stack-sheet--white">
            <div class="container">
                <div class="section-title-center" data-reveal>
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
                                data-reveal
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
        </section>
    </div>

    <div class="stack-slot stack-slot--cabin">
        <section class="section stack-sheet cabin-section" aria-labelledby="cabin-title">
            <div class="container cabin-layout">
                <div class="cabin-copy" data-reveal>
                    <h2 id="cabin-title">Kalau kursinya dilipat, seluas apa bagasinya?</h2>
                    <p>Lihat perubahan ruang bagasi saat sandaran kursi belakang dilipat.</p>
                </div>
                <figure class="cabin-compare" id="cabin-compare">
                    <div class="cabin-images">
                        <div class="cabin-frame cabin-before">
                            <img src="{{ asset('assets/kabin/kursi-tegak.webp') }}" alt="Bagasi dengan sandaran kursi belakang tegak." width="1254" height="627" loading="lazy" decoding="async">
                            <span aria-hidden="true">Sebelum</span>
                        </div>
                        <div class="cabin-frame cabin-after">
                            <img src="{{ asset('assets/kabin/kursi-terlipat.webp') }}" alt="Sandaran kursi terlipat ke depan dan lantai bagasi memanjang." width="1254" height="627" loading="lazy" decoding="async">
                            <span aria-hidden="true">Sesudah</span>
                        </div>
                        <span class="cabin-divider" aria-hidden="true"></span>
                        <input id="cabin-slider" class="cabin-slider" type="range" min="0" max="100" value="50"
                               aria-label="Bandingkan kursi belakang tegak dan terlipat" aria-describedby="cabin-caption" hidden>
                    </div>
                    <figcaption id="cabin-caption"><span class="cabin-hint">Geser untuk membandingkan. </span>Ilustrasi konfigurasi kabin.</figcaption>
                </figure>
            </div>
        </section>
    </div>

    {{-- Tentang Kami / Keunggulan Kami --}}
    <div id="keunggulan" class="stack-slot stack-slot--about">
        <section class="section stack-sheet stack-sheet--cream">
            <div class="container">
                <div class="section-title-center" data-reveal>
                    <h2>Tentang Kami</h2>
                    <p>Layanan sewa mobil yang praktis, aman, dan dapat diandalkan.</p>
                </div>
                <div class="features-grid">
                    <div class="feature-item" data-reveal>
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M9 16l2 2 4-4"/></svg>
                        </div>
                        <h3>Pemesanan Mudah</h3>
                        <p>Pilih armada dan tentukan tanggal sewa langsung secara online dalam beberapa langkah.</p>
                    </div>
                    <div class="feature-item" data-reveal>
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <h3>Armada Terawat</h3>
                        <p>Seluruh unit selalu melalui pemeriksaan rutin agar perjalanan Anda tetap tenang dan nyaman.</p>
                    </div>
                    <div class="feature-item" data-reveal>
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/></svg>
                        </div>
                        <h3>Harga Transparan</h3>
                        <p>Tarif harian jelas sejak awal tanpa biaya tersembunyi dengan rincian transaksi yang rapi.</p>
                    </div>
                    <div class="feature-item" data-reveal>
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

    // Tall sections pin only after their bottom edge reaches the viewport.
    var stack = document.querySelector('.stack-stage');
    var nav = document.querySelector('.site-nav');
    if ('ResizeObserver' in window) {
        var sizes = new ResizeObserver(function (entries) {
            entries.forEach(function (entry) {
                var box = entry.borderBoxSize && entry.borderBoxSize[0];
                var height = box ? box.blockSize : entry.target.offsetHeight;
                if (entry.target === nav) {
                    stack.style.setProperty('--stack-nav-height', height + 'px');
                } else {
                    entry.target.style.setProperty('--section-height', height + 'px');
                }
            });
        });
        sizes.observe(nav);
        stack.querySelectorAll('.stack-slot').forEach(function (slot) {
            sizes.observe(slot);
        });
    }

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
                });
            });
        });
    }

    var compare = document.getElementById('cabin-compare');
    var slider = document.getElementById('cabin-slider');
    function updateComparison() {
        compare.style.setProperty('--split', slider.value + '%');
        slider.setAttribute('aria-valuetext', slider.value + '% kursi tegak, ' + (100 - slider.value) + '% kursi terlipat');
    }
    updateComparison();
    slider.addEventListener('input', updateComparison);
    compare.classList.add('is-interactive');
    slider.hidden = false;

    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var reveals = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-inview');
                    reveals.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        stack.querySelectorAll('[data-reveal]').forEach(function (element) {
            reveals.observe(element);
        });
        document.documentElement.classList.add('js-reveal');
    }
})();
</script>
@endpush

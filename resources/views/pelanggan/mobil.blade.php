@extends('layouts.pelanggan')

@section('title', 'Daftar Mobil | Rental Mobil')

@section('content')
<section class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Daftar Mobil</h1>
            <p>Cari dan pilih kendaraan sesuai kebutuhan serta anggaran perjalanan Anda.</p>
        </div>
        <div style="font-size:12.5px; color:var(--muted);">Menampilkan <strong>{{ $mobil->count() }}</strong> kendaraan</div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        @if (session('error'))
            <div class="alert alert-error" style="margin-bottom:18px;">{{ session('error') }}</div>
        @endif

        <div class="filter-toolbar">
            <form method="GET" action="{{ route('pelanggan.mobil') }}" class="search-bar">
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama mobil, jenis, atau nomor plat...">
                <button type="submit" class="btn btn-gold">Cari</button>
                @if ($cari !== '')
                    <a href="{{ route('pelanggan.mobil') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
            <div class="filter-chips">
                @foreach ($kategoriList as $kat)
                    @php
                        $isActive = strcasecmp($cari, $kat) === 0;
                        $label = $kat === '' ? 'Semua' : $kat;
                        $href = $kat === '' ? route('pelanggan.mobil') : route('pelanggan.mobil', ['cari' => $kat]);
                    @endphp
                    <a href="{{ $href }}" class="chip {{ $isActive ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        @if ($mobil->isEmpty())
            <div class="panel-card empty-state">
                <p>Mobil dengan kata kunci "<strong>{{ $cari }}</strong>" tidak ditemukan.</p>
                <a href="{{ route('pelanggan.mobil') }}" class="btn btn-gold">Tampilkan Semua Mobil</a>
            </div>
        @else
            <div class="car-grid">
                @foreach ($mobil as $m)
                    @php
                        $foto = $m->fotoInfo();
                        $tersedia = $m->isTersedia();
                    @endphp
                    <article class="car-card">
                        <div class="car-thumb {{ $foto['studio'] ? 'is-studio' : 'is-photo' }}">
                            <img src="{{ $foto['src'] }}" alt="Foto {{ $m->nama_mobil }}" loading="lazy">
                            @unless ($tersedia)
                                <span class="car-badge-sold">Disewa</span>
                            @endunless
                        </div>
                        <div class="car-body">
                            <h3 class="car-name">{{ $m->nama_mobil }}</h3>
                            <div class="car-meta">
                                {{ $m->kode_mobil }} &middot; {{ $m->jenis }} &middot; {{ $m->no_plat }}
                            </div>
                            <div class="car-footer">
                                <div class="car-price">Rp {{ number_format((float) $m->harga_sewa, 0, ',', '.') }}<span>/hari</span></div>
                                @if ($tersedia)
                                    <a href="{{ route('pelanggan.sewa.create', $m) }}" class="car-link">Sewa Sekarang</a>
                                @else
                                    <span class="car-link disabled">Tidak Tersedia</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

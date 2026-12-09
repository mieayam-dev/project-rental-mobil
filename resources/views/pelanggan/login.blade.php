@extends('layouts.pelanggan')

@section('title', 'Masuk Pelanggan | Rental Mobil')
@section('hide_footer', '1')

@section('content')
<main class="auth-wrap">
    <div class="form-card">
        <h1>Masuk Pelanggan</h1>
        <p class="form-sub">Masuk menggunakan kode pelanggan dan nomor KTP terdaftar.</p>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('pelanggan.login.submit') }}">
            @csrf
            <div class="form-group">
                <label for="kode_pelanggan">Kode Pelanggan</label>
                <input id="kode_pelanggan" name="kode_pelanggan" value="{{ old('kode_pelanggan') }}" placeholder="Contoh: PLG001" required>
            </div>
            <div class="form-group">
                <label for="no_ktp">No. KTP</label>
                <input id="no_ktp" name="no_ktp" placeholder="Masukkan nomor KTP" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-gold" style="flex:1;">Masuk</button>
                <a href="{{ route('pelanggan.beranda') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>

        <div class="auth-switch">
            Belum terdaftar? <a href="{{ route('pelanggan.register') }}">Daftar sebagai pelanggan</a>
        </div>
    </div>
</main>
@endsection

@extends('layouts.pelanggan')

@section('title', 'Daftar Pelanggan | Rental Mobil')
@section('hide_footer', '1')

@section('content')
<main class="auth-wrap">
    <div class="form-card" style="max-width:520px;">
        <h1>Daftar Pelanggan</h1>
        <p class="form-sub">Buat akun pelanggan baru untuk mulai menyewa kendaraan.</p>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('pelanggan.register.submit') }}">
            @csrf
            <div class="form-group">
                <label for="kode_pelanggan">Kode Pelanggan</label>
                <input id="kode_pelanggan" name="kode_pelanggan" value="{{ old('kode_pelanggan') }}" placeholder="Contoh: PLG005" maxlength="20" required>
            </div>
            <div class="form-group">
                <label for="nama_pelanggan">Nama Lengkap</label>
                <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Masukkan nama lengkap" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="no_telepon">No. Telepon</label>
                <input id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx" maxlength="25" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
            </div>
            <div class="form-group">
                <label for="no_ktp">No. KTP</label>
                <input id="no_ktp" name="no_ktp" value="{{ old('no_ktp') }}" placeholder="Nomor identitas KTP" maxlength="30" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-gold" style="flex:1;">Daftar Sekarang</button>
                <a href="{{ route('pelanggan.login') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>

        <div class="auth-switch">
            Sudah punya akun? <a href="{{ route('pelanggan.login') }}">Masuk di sini</a>
        </div>
    </div>
</main>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Pelanggan - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Data Pelanggan</h1>
        <p>Masukkan informasi pelanggan baru.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.pelanggan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Kode Pelanggan</label>
            <input type="text" name="kode_pelanggan" value="{{ old('kode_pelanggan') }}" placeholder="PLG001" required maxlength="20">
        </div>
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required maxlength="100">
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" required maxlength="25">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="4" required>{{ old('alamat') }}</textarea>
        </div>
        <div class="form-group">
            <label>No. KTP</label>
            <input type="text" name="no_ktp" value="{{ old('no_ktp') }}" required maxlength="30">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

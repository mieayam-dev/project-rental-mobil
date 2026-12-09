@extends('layouts.admin')

@section('title', 'Edit Pelanggan - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Data Pelanggan</h1>
        <p>Perbarui informasi pelanggan {{ $pelanggan->nama_pelanggan }}.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.pelanggan.update', $pelanggan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Kode Pelanggan</label>
            <input name="kode_pelanggan" required maxlength="20" value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}">
        </div>
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input name="nama_pelanggan" required maxlength="100" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input name="no_telepon" required maxlength="25" value="{{ old('no_telepon', $pelanggan->no_telepon) }}">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="4" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>
        <div class="form-group">
            <label>No. KTP</label>
            <input name="no_ktp" required maxlength="30" value="{{ old('no_ktp', $pelanggan->no_ktp) }}">
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            <a class="btn btn-secondary" href="{{ route('admin.pelanggan.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection

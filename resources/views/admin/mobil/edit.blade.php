@extends('layouts.admin')

@section('title', 'Edit Mobil - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Data Mobil</h1>
        <p>Perbarui rincian unit {{ $mobil->nama_mobil }}.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.mobil.update', $mobil) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Mobil</label>
            <input type="text" name="kode_mobil" value="{{ old('kode_mobil', $mobil->kode_mobil) }}" maxlength="20" required>
        </div>

        <div class="form-group">
            <label>Nama Mobil</label>
            <input type="text" name="nama_mobil" value="{{ old('nama_mobil', $mobil->nama_mobil) }}" maxlength="100" required>
        </div>

        <div class="form-group">
            <label>No. Plat</label>
            <input type="text" name="no_plat" value="{{ old('no_plat', $mobil->no_plat) }}" maxlength="20" required>
        </div>

        <div class="form-group">
            <label>Jenis Mobil</label>
            <select name="jenis" required>
                @foreach ($jenisList as $j)
                    <option value="{{ $j }}" {{ old('jenis', $mobil->jenis) === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Harga Sewa / Hari (Rp)</label>
            <input type="number" name="harga_sewa" min="0" value="{{ old('harga_sewa', (int) $mobil->harga_sewa) }}" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="Tersedia" {{ old('status', $mobil->status) === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Disewa" {{ old('status', $mobil->status) === 'Disewa' ? 'selected' : '' }}>Disewa</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.mobil.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

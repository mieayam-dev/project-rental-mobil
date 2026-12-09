@extends('layouts.admin')

@section('title', 'Tambah Mobil - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Data Mobil</h1>
        <p>Masukkan informasi unit kendaraan baru ke dalam katalog armada.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.mobil.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Kode Mobil</label>
            <input type="text" name="kode_mobil" value="{{ old('kode_mobil') }}" placeholder="Contoh: MBL017" maxlength="20" required>
        </div>

        <div class="form-group">
            <label>Nama Mobil</label>
            <input type="text" name="nama_mobil" value="{{ old('nama_mobil') }}" placeholder="Contoh: Toyota Avanza" maxlength="100" required>
        </div>

        <div class="form-group">
            <label>No. Plat</label>
            <input type="text" name="no_plat" value="{{ old('no_plat') }}" placeholder="Contoh: B 1234 ABC" maxlength="20" required>
        </div>

        <div class="form-group">
            <label>Jenis Mobil</label>
            <select name="jenis" required>
                <option value="">-- Pilih Jenis --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Harga Sewa / Hari (Rp)</label>
            <input type="number" name="harga_sewa" min="0" value="{{ old('harga_sewa') }}" placeholder="Contoh: 350000" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="Tersedia" {{ old('status', 'Tersedia') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Disewa" {{ old('status') === 'Disewa' ? 'selected' : '' }}>Disewa</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Mobil</button>
            <a href="{{ route('admin.mobil.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

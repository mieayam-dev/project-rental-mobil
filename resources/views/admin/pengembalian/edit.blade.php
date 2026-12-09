@extends('layouts.admin')

@section('title', 'Edit Pengembalian - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Pengembalian Mobil</h1>
        <p>Perbarui catatan pengembalian untuk transaksi {{ $pengembalian->transaksi?->kode_rental ?? '-' }}.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.pengembalian.update', $pengembalian) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Transaksi Rental</label>
            <input value="{{ ($pengembalian->transaksi?->kode_rental ?? '-') . ' | ' . ($pengembalian->transaksi?->mobil?->nama_mobil ?? '-') . ' (' . ($pengembalian->transaksi?->mobil?->no_plat ?? '-') . ') | ' . ($pengembalian->transaksi?->pelanggan?->nama_pelanggan ?? '-') }}" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali Aktual</label>
            <input type="date" name="tanggal_kembali_aktual" value="{{ old('tanggal_kembali_aktual', $pengembalian->tanggal_kembali_aktual?->toDateString()) }}" required>
        </div>

        <div class="form-group">
            <label>Kondisi Mobil</label>
            <select name="kondisi_mobil" required>
                @foreach ($kondisiList as $k)
                    <option value="{{ $k }}" {{ old('kondisi_mobil', $pengembalian->kondisi_mobil) === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Denda (Rp)</label>
            <input type="number" name="denda" min="0" step="1000" value="{{ old('denda', (int) $pengembalian->denda) }}" required>
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" rows="3">{{ old('catatan', $pengembalian->catatan) }}</textarea>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            <a class="btn btn-secondary" href="{{ route('admin.pengembalian.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection

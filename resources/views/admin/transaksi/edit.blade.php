@extends('layouts.admin')

@section('title', 'Edit Transaksi - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Transaksi Rental</h1>
        <p>Perbarui data transaksi {{ $transaksi->kode_rental }}.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.transaksi.update', $transaksi) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Rental</label>
            <input type="text" name="kode_rental" value="{{ old('kode_rental', $transaksi->kode_rental) }}" maxlength="30" required>
        </div>

        <div class="form-group">
            <label>Mobil</label>
            <select name="id_mobil" id="id_mobil" onchange="hitungTotal()" required>
                @foreach ($mobilList as $m)
                    <option value="{{ $m->id_mobil }}" data-harga="{{ (int) $m->harga_sewa }}" {{ (string) old('id_mobil', $transaksi->id_mobil) === (string) $m->id_mobil ? 'selected' : '' }}>
                        {{ $m->nama_mobil }} - {{ $m->no_plat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pelanggan</label>
            <select name="id_pelanggan" required>
                @foreach ($pelangganList as $p)
                    <option value="{{ $p->id_pelanggan }}" {{ (string) old('id_pelanggan', $transaksi->id_pelanggan) === (string) $p->id_pelanggan ? 'selected' : '' }}>
                        {{ $p->nama_pelanggan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Rental</label>
            <input type="date" name="tanggal_rental" value="{{ old('tanggal_rental', $transaksi->tanggal_rental?->toDateString()) }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $transaksi->tanggal_kembali?->toDateString()) }}" required>
        </div>

        <div class="form-group">
            <label>Lama Rental (hari)</label>
            <input type="number" name="lama_rental" id="lama" min="1" value="{{ old('lama_rental', $transaksi->lama_rental) }}" oninput="hitungTotal()" required>
        </div>

        <div class="form-group">
            <label>Total Harga (Rp)</label>
            <input type="number" name="total_harga" id="total" min="0" value="{{ old('total_harga', (int) $transaksi->total_harga) }}" required>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" required>
                @foreach ($metodeList as $key => $info)
                    <option value="{{ $key }}" {{ old('metode_pembayaran', $transaksi->metode_pembayaran) === $key ? 'selected' : '' }}>
                        {{ $info['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pengambilan Unit</label>
            <select name="layanan_pengambilan" required>
                @foreach ($layananList as $layanan)
                    <option value="{{ $layanan }}" {{ old('layanan_pengambilan', $transaksi->layanan_pengambilan) === $layanan ? 'selected' : '' }}>
                        {{ $layanan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Catatan Pelanggan</label>
            <textarea name="catatan_pelanggan" rows="2">{{ old('catatan_pelanggan', $transaksi->catatan_pelanggan) }}</textarea>
        </div>

        @if ($transaksi->hasBuktiPembayaran())
            <div class="form-group">
                <label>Bukti Pembayaran Pelanggan</label>
                <div class="admin-bukti-preview">
                    <a href="{{ $transaksi->buktiPembayaranUrl() }}" target="_blank" rel="noopener">
                        <img src="{{ $transaksi->buktiPembayaranUrl() }}" alt="Bukti pembayaran {{ $transaksi->kode_rental }}">
                    </a>
                    <a href="{{ $transaksi->buktiPembayaranUrl() }}" target="_blank" rel="noopener" class="btn btn-secondary btn-small">Buka Ukuran Penuh</a>
                </div>
            </div>
        @endif

        <div class="form-group">
            <label>Status Rental</label>
            <select name="status" required>
                @foreach ($statusList as $st)
                    <option value="{{ $st }}" {{ old('status', $transaksi->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function hitungTotal() {
        var select = document.getElementById('id_mobil');
        var harga = parseInt(select.options[select.selectedIndex].getAttribute('data-harga') || 0, 10);
        var lama = parseInt(document.getElementById('lama').value || 0, 10);
        if (harga > 0 && lama > 0) {
            document.getElementById('total').value = harga * lama;
        }
    }
</script>
@endpush

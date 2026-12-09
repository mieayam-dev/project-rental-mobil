@extends('layouts.admin')

@section('title', 'Tambah Transaksi Rental - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Transaksi Rental</h1>
        <p>Buat catatan transaksi penyewaan kendaraan baru.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.transaksi.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Kode Rental</label>
            <input type="text" name="kode_rental" value="{{ old('kode_rental', 'RNT' . now()->format('ymdHis')) }}" placeholder="Contoh: RNT001" required maxlength="30">
        </div>

        <div class="form-group">
            <label>Mobil</label>
            <select name="id_mobil" id="id_mobil" onchange="ambilHarga()" required>
                <option value="">-- Pilih Mobil Tersedia --</option>
                @foreach ($mobilList as $m)
                    <option value="{{ $m->id_mobil }}" data-harga="{{ (int) $m->harga_sewa }}" {{ (string) old('id_mobil') === (string) $m->id_mobil ? 'selected' : '' }}>
                        {{ $m->nama_mobil }} - {{ $m->no_plat }} (Rp {{ number_format((float) $m->harga_sewa, 0, ',', '.') }}/hari)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pelanggan</label>
            <select name="id_pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelangganList as $p)
                    <option value="{{ $p->id_pelanggan }}" {{ (string) old('id_pelanggan') === (string) $p->id_pelanggan ? 'selected' : '' }}>
                        {{ $p->nama_pelanggan }} ({{ $p->kode_pelanggan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Rental</label>
            <input type="date" name="tanggal_rental" id="tanggal_rental" value="{{ old('tanggal_rental', $today) }}" onchange="syncLama()" required>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', $tomorrow) }}" onchange="syncLama()" required>
        </div>

        <div class="form-group">
            <label>Lama Rental (hari)</label>
            <input type="number" name="lama_rental" id="lama_rental" min="1" value="{{ old('lama_rental', 1) }}" oninput="hitungTotal()" required>
        </div>

        <div class="form-group">
            <label>Harga Sewa / Hari (Rp)</label>
            <input type="number" id="harga" readonly>
        </div>

        <div class="form-group">
            <label>Total Harga (Rp)</label>
            <input type="number" id="total" name="total_harga" value="{{ old('total_harga') }}" readonly>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" required>
                @foreach ($metodeList as $key => $info)
                    <option value="{{ $key }}" {{ old('metode_pembayaran') === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pengambilan Unit</label>
            <select name="layanan_pengambilan" required>
                @foreach ($layananList as $layanan)
                    <option value="{{ $layanan }}" {{ old('layanan_pengambilan') === $layanan ? 'selected' : '' }}>{{ $layanan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Catatan (Opsional)</label>
            <textarea name="catatan_pelanggan" rows="2" placeholder="Catatan tambahan jika ada">{{ old('catatan_pelanggan') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function hitungTotal() {
        var harga = parseInt(document.getElementById('harga').value || 0, 10);
        var lama = parseInt(document.getElementById('lama_rental').value || 0, 10);
        document.getElementById('total').value = harga * lama;
    }

    function ambilHarga() {
        var select = document.getElementById('id_mobil');
        var opt = select.options[select.selectedIndex];
        var harga = opt ? opt.getAttribute('data-harga') : 0;
        document.getElementById('harga').value = harga || 0;
        hitungTotal();
    }

    function syncLama() {
        var t1 = document.getElementById('tanggal_rental').value;
        var t2 = document.getElementById('tanggal_kembali').value;
        if (t1 && t2) {
            var diff = Math.round((new Date(t2) - new Date(t1)) / (1000 * 60 * 60 * 24));
            if (diff >= 1) {
                document.getElementById('lama_rental').value = diff;
                hitungTotal();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', ambilHarga);
</script>
@endpush

@extends('layouts.admin')

@section('title', 'Catat Pengembalian - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Catat Pengembalian Mobil</h1>
        <p>Pilih transaksi yang sedang berjalan untuk menyelesaikan pengembalian kendaraan dan menghitung denda keterlambatan otomatis.</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('admin.pengembalian.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="id_rental">Transaksi Rental yang Dikembalikan</label>
            <select name="id_rental" id="id_rental" onchange="hitungDendaOtomatis()" required>
                <option value="">-- Pilih transaksi berjalan --</option>
                @foreach ($transaksiBerjalan as $d)
                    @php
                        $telat = $d->hariTerlambat();
                    @endphp
                    <option
                        value="{{ $d->id_rental }}"
                        data-batas="{{ $d->tanggal_kembali?->toDateString() }}"
                        data-batas-label="{{ $d->tanggal_kembali?->format('d-m-Y') }}"
                        data-harga="{{ (int) ($d->mobil?->harga_sewa ?? 0) }}"
                        {{ (string) $selectedRentalId === (string) $d->id_rental ? 'selected' : '' }}
                    >
                        {{ $d->kode_rental }} | {{ $d->mobil?->nama_mobil }} ({{ $d->mobil?->no_plat }}) | {{ $d->pelanggan?->nama_pelanggan }} | batas {{ $d->tanggal_kembali?->format('d-m-Y') }}{{ $telat > 0 ? ' [Terlambat ' . $telat . ' hari]' : '' }}
                    </option>
                @endforeach
            </select>
            <div class="hint">Hanya transaksi berstatus Berjalan yang belum dicatat pengembaliannya yang muncul.</div>
        </div>

        <div class="form-group">
            <label for="tanggal_kembali_aktual">Tanggal Kembali Aktual</label>
            <input type="date" id="tanggal_kembali_aktual" name="tanggal_kembali_aktual" value="{{ old('tanggal_kembali_aktual', $today) }}" onchange="hitungDendaOtomatis()" required>
        </div>

        <div class="form-group">
            <label for="kondisi_mobil">Kondisi Mobil</label>
            <select name="kondisi_mobil" id="kondisi_mobil" required>
                <option value="">-- Pilih kondisi --</option>
                @foreach ($kondisiList as $k)
                    <option value="{{ $k }}" {{ old('kondisi_mobil', 'Baik') === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="denda">Denda (Rp)</label>
            <input type="number" id="denda" name="denda" min="0" step="1000" value="{{ old('denda', 0) }}" required>
            <div class="denda-calc-box" id="dendaCalcBox" hidden></div>
        </div>

        <div class="form-group">
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3" placeholder="Opsional, misalnya kondisi bahan bakar atau kerusakan">{{ old('catatan') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Pengembalian</button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function hitungDendaOtomatis() {
    var sel = document.getElementById('id_rental');
    var tglEl = document.getElementById('tanggal_kembali_aktual');
    var dendaEl = document.getElementById('denda');
    var box = document.getElementById('dendaCalcBox');
    if (!sel || !tglEl || !dendaEl || !box) return;

    var opt = sel.options[sel.selectedIndex];
    var batas = opt ? opt.getAttribute('data-batas') : '';
    var batasLabel = opt ? opt.getAttribute('data-batas-label') : '';
    var harga = opt ? parseInt(opt.getAttribute('data-harga') || '0', 10) : 0;
    var aktual = tglEl.value;

    if (!batas || !aktual) {
        box.hidden = true;
        return;
    }

    var dBatas = new Date(batas + 'T00:00:00');
    var dAktual = new Date(aktual + 'T00:00:00');
    var diffDays = Math.round((dAktual - dBatas) / (1000 * 60 * 60 * 24));

    box.hidden = false;
    if (diffDays > 0) {
        var est = diffDays * harga;
        dendaEl.value = est;
        box.className = 'denda-calc-box is-overdue';
        box.innerText = 'Terlambat ' + diffDays + ' hari dari batas ' + batasLabel + ' (tarif Rp ' + new Intl.NumberFormat('id-ID').format(harga) + '/hari). Estimasi denda otomatis: Rp ' + new Intl.NumberFormat('id-ID').format(est) + ' (masih dapat disesuaikan manual).';
    } else {
        dendaEl.value = 0;
        box.className = 'denda-calc-box is-ontime';
        box.innerText = 'Pengembalian tepat waktu (batas kembali ' + batasLabel + '). Denda keterlambatan Rp 0.';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    @if (! old('denda'))
        hitungDendaOtomatis();
    @endif
});
</script>
@endpush

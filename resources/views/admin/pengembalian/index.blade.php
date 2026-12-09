@extends('layouts.admin')

@section('title', 'Pengembalian Mobil - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Pengembalian Mobil</h1>
        <p>Catat pengembalian unit kendaraan, kondisi akhir, serta denda bila ada.</p>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <a href="{{ route('admin.pengembalian.create') }}" class="btn btn-primary">+ Catat Pengembalian</a>
        <form method="GET" action="{{ route('admin.pengembalian.index') }}" class="search-form">
            <input type="text" name="cari" placeholder="Cari kode rental, mobil, pelanggan..." value="{{ $cari }}">
            <button class="btn btn-secondary" type="submit">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="count">Jumlah catatan pengembalian: <b>{{ $pengembalianList->count() }}</b></div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Rental</th>
                <th>Mobil</th>
                <th>Plat</th>
                <th>Pelanggan</th>
                <th>Tanggal Kembali</th>
                <th>Kondisi Mobil</th>
                <th>Denda</th>
                <th>Status Rental</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengembalianList as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $d->transaksi?->kode_rental ?? '-' }}</strong></td>
                    <td>{{ $d->transaksi?->mobil?->nama_mobil ?? '-' }}</td>
                    <td>{{ $d->transaksi?->mobil?->no_plat ?? '-' }}</td>
                    <td>{{ $d->transaksi?->pelanggan?->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $d->tanggal_kembali_aktual?->format('d-m-Y') }}</td>
                    <td>{{ $d->displayKondisi() }}</td>
                    <td>Rp {{ number_format((float) $d->denda, 0, ',', '.') }}</td>
                    <td><span class="status status-selesai">{{ $d->transaksi?->status ?? 'Selesai' }}</span></td>
                    <td>
                        <div class="aksi">
                            <a class="btn btn-warning btn-small" href="{{ route('admin.pengembalian.edit', $d) }}">Edit</a>
                            <form action="{{ route('admin.pengembalian.destroy', $d) }}" method="POST" onsubmit="return confirm('Hapus catatan pengembalian ini? Status rental tetap Selesai dan mobil tetap Tersedia.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">Belum ada data pengembalian mobil.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

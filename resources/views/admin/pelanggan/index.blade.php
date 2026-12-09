@extends('layouts.admin')

@section('title', 'Data Pelanggan - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Data Pelanggan</h1>
        <p>Tambah, lihat, ubah, dan hapus data pelanggan terdaftar.</p>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
        <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="search-form">
            <input type="text" name="cari" placeholder="Cari kode, nama, telepon, atau KTP" value="{{ $cari }}">
            <button class="btn btn-secondary" type="submit">Cari</button>
            @if ($cari !== '')
                <a class="btn btn-secondary" href="{{ route('admin.pelanggan.index') }}">Reset</a>
            @endif
        </form>
    </div>

    <div class="count">Jumlah data: <b>{{ $pelangganList->count() }}</b></div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama Pelanggan</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>No. KTP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelangganList as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $d->kode_pelanggan }}</strong></td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td>{{ $d->no_telepon }}</td>
                    <td>{{ $d->alamat }}</td>
                    <td>{{ $d->no_ktp }}</td>
                    <td>
                        <div class="aksi">
                            <a class="btn btn-warning btn-small" href="{{ route('admin.pelanggan.edit', $d) }}">Edit</a>
                            <form action="{{ route('admin.pelanggan.destroy', $d) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">Data pelanggan tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

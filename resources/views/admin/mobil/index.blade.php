@extends('layouts.admin')

@section('title', 'Data Mobil - Rental Mobil')

@section('content')
<div class="topbar">
    <div>
        <h1>Data Mobil</h1>
        <p>Kelola daftar armada, tarif harian, dan status ketersediaan kendaraan.</p>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <a href="{{ route('admin.mobil.create') }}" class="btn btn-primary">+ Tambah Mobil</a>

        <form method="GET" action="{{ route('admin.mobil.index') }}" class="search-form">
            <input type="text" name="cari" placeholder="Cari kode, nama, plat, atau jenis..." value="{{ $cari }}">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('admin.mobil.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="count">Jumlah kendaraan: <b>{{ $mobilList->count() }}</b></div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Mobil</th>
                <th>No. Plat</th>
                <th>Jenis</th>
                <th>Harga / Hari</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mobilList as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $data->kode_mobil }}</strong></td>
                    <td>{{ $data->nama_mobil }}</td>
                    <td>{{ $data->no_plat }}</td>
                    <td>{{ $data->jenis }}</td>
                    <td>Rp {{ number_format((float) $data->harga_sewa, 0, ',', '.') }}</td>
                    <td>
                        @if ($data->isTersedia())
                            <span class="status status-tersedia">Tersedia</span>
                        @else
                            <span class="status status-disewa">Disewa</span>
                        @endif
                    </td>
                    <td>
                        <div class="aksi">
                            <a href="{{ route('admin.mobil.edit', $data) }}" class="btn btn-warning btn-small">Edit</a>
                            <form action="{{ route('admin.mobil.destroy', $data) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Data mobil tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

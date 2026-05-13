@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Barang</h3>

    <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">
        Tambah Barang
    </a>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th style="width:50px;">No</th>
                <th style="width:130px;">Gambar</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga / Hari</th>
                <th style="width:150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    {{-- KOLOM GAMBAR --}}
                    <td>
                        @if($item->image)
                            <img 
                                src="{{ asset('storage/' . (str_contains($item->image, 'items/') ? $item->image : 'items/'.$item->image)) }}"
                                style="width:100%; height:90px; object-fit:cover; border-radius:6px;"
                                onerror="this.src='https://via.placeholder.com/120x90?text=No+Image'">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>

                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>

                    <td>
                        <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Dashboard {{ ucfirst(auth()->user()->role) }}</h4>
            <p class="text-muted small mb-0">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
        
        <div class="d-flex gap-2">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('barang.index') }}" class="btn btn-dark btn-sm px-3">Kelola Semua Barang</a>
            @endif

            @if (auth()->user()->role == 'pemilik')
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm px-3">+ Tambah Barangku</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TAMPILAN KHUSUS PENYEWA (SISKA) --}}
    @if(auth()->user()->role == 'penyewa' || isset($transactions))
        <h6 class="fw-bold mb-3">Riwayat Penyewaan Saya</h6>
        <div class="border rounded-3 overflow-hidden bg-white">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small text-muted ps-3">Barang</th>
                        <th class="small text-muted">Tgl Sewa</th>
                        <th class="small text-muted">Total Harga</th>
                        <th class="small text-muted">Status</th>
                        <th class="small text-muted text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trans)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-medium">{{ $trans->item->name ?? 'Barang Dihapus' }}</div>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($trans->start_date)->format('d M Y') }}</td>
                        <td class="small fw-bold">Rp {{ number_format($trans->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $trans->status == 'returned' ? 'bg-secondary' : 'bg-success' }}">
                                {{ $trans->status == 'returned' ? 'Dikembalikan' : 'Sedang Disewa' }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            @if($trans->status != 'returned')
                                <form action="{{ route('transactions.return', $trans->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary btn-sm" onclick="return confirm('Kembalikan barang ini?')">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small fst-italic">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">Kamu belum pernah menyewa barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- TAMPILAN KHUSUS ADMIN/PEMILIK (DAFTAR BARANG) --}}
    @else
        <h6 class="fw-bold mb-3">Daftar Barang Terbaru</h6>
        <div class="border rounded-3 overflow-hidden bg-white">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small text-muted ps-3">Barang</th>
                        
                        {{-- KHUSUS ADMIN: Kolom Nama Pemilik --}}
                        @if(auth()->user()->role == 'admin')
                            <th class="small text-muted">Pemilik</th>
                        @endif
                        
                        <th class="small text-muted">Harga/Hari</th>
                        
                        {{-- ADMIN & PEMILIK: Kolom Berapa Kali Disewa --}}
                        <th class="small text-muted text-center">Total Disewa</th>
                        
                        <th class="small text-muted">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $item)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-medium">{{ $item->name }}</div>
                            <small class="text-muted">{{ $item->category->name ?? '-' }}</small>
                        </td>
                        
                        {{-- KHUSUS ADMIN: Menampilkan Nama Pemilik --}}
                        @if(auth()->user()->role == 'admin')
                            <td class="small">
                                <span class="badge bg-light text-dark border">
                                    {{ $item->owner->name ?? 'Admin/Sistem' }}
                                </span>
                            </td>
                        @endif

                        <td class="small">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                        
                        {{-- ADMIN & PEMILIK: Menghitung jumlah transaksi per barang secara otomatis --}}
                        <td class="small fw-bold text-center text-primary">
                            {{ \App\Models\Transaction::where('item_id', $item->id)->count() }} kali
                        </td>
                        
                        <td>
                            <span class="badge rounded-pill {{ $item->status == 'available' ? 'bg-success' : 'bg-danger' }}">
                                {{ $item->status == 'available' ? 'Tersedia' : 'Disewa' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role == 'admin' ? '5' : '4' }}" class="text-center py-5 text-muted small">Belum ada barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
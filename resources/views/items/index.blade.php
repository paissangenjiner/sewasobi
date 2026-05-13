<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog SewaSobi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #f8fafc; }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-item { 
            border: none; 
            border-radius: 15px; 
            overflow: hidden; 
            transition: all 0.3s ease;
            background: white;
        }
        .card-item:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; 
        }
        .img-wrapper { height: 200px; overflow: hidden; background: #f1f5f9; }
        .img-wrapper img { object-fit: cover; width: 100%; height: 100%; }
        .price-tag { font-size: 1.25rem; font-weight: 700; color: #2563eb; }
        .btn-sewa { border-radius: 10px; font-weight: 600; padding: 10px; }
        .alert-floating {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1060;
            min-width: 300px;
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Sewa<span>Sobi</span></a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item me-3">
                        <span class="nav-link text-white small">Halo, <strong>{{ auth()->user()->name }}</strong></span>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link btn btn-outline-light btn-sm px-3" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form action="/logout" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-danger btn-sm px-3">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary btn-sm px-4 text-white" href="{{ route('login') }}">Masuk</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- HERO SECTION --}}
<div class="bg-dark text-white py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Katalog Barang Hobimu</h1>
        <p class="lead opacity-75">Sewa peralatan hobi kualitas premium dengan harga terjangkau.</p>
    </div>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="container">
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <svg class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg>
                <strong>Sukses!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

{{-- CONTENT --}}
<div class="container">
    <div class="row g-4">
        @forelse ($items as $item)
            <div class="col-md-4 col-lg-3">
                <div class="card card-item shadow-sm h-100">
                    <div class="img-wrapper position-relative">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <span class="text-muted small">No Image</span>
                            </div>
                        @endif
                        <span class="position-absolute top-0 end-0 m-2 badge rounded-pill {{ $item->status == 'available' ? 'bg-success' : 'bg-danger' }}">
                            {{ $item->status == 'available' ? 'Tersedia' : 'Disewa' }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">
                            {{ $item->category->name ?? 'Uncategorized' }}
                        </small>
                        <h5 class="card-title fw-bold mt-1">{{ $item->name }}</h5>
                        
                        <div class="mt-auto">
                            <div class="d-flex align-items-baseline gap-1 mb-3">
                                <span class="price-tag">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</span>
                                <small class="text-muted">/hari</small>
                            </div>

                            @if($item->status == 'available')
                                <a href="{{ route('transactions.processRent', $item->id) }}" class="btn btn-primary btn-sewa w-100">
                                    Sewa Sekarang
                                </a>
                            @else
                                <button class="btn btn-secondary btn-sewa w-100" disabled>Sedang Disewa</button>
                            @endif

                            {{-- FITUR ADMIN --}}
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <div class="d-flex gap-2 mt-2 border-top pt-2">
                                        <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-outline-warning btn-sm flex-grow-1">Edit</a>
                                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="flex-grow-1 m-0">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Hapus barang?')">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada barang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</div>

<footer class="py-5 mt-5 border-top bg-white">
    <div class="container text-center text-muted small">
        &copy; 2026 SewaSobi — Ujian Tengah Semester Pemrograman Web Lanjut
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
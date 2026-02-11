@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0f0c29; /* Warna gelap ala venue konser */
        background: linear-gradient(to right, #0f0c29, #302b63, #24243e);
        color: #fff;
    }
    .ticket-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px); /* Efek kaca */
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        transition: transform 0.3s ease;
    }
    .ticket-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 212, 255, 0.3);
    }
    .neon-text {
        text-shadow: 0 0 10px #00d4ff, 0 0 20px #00d4ff;
        font-weight: bold;
    }
    .price-tag {
        font-size: 1.5rem;
        color: #f39c12;
        font-weight: bold;
    }
</style>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1 class="neon-text text-uppercase">Exclusive Events</h1>
        <a href="{{ route('tickets.create') }}" class="btn btn-outline-light rounded-pill px-4">
            + Tambah Tiket Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-info bg-info text-white border-0">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($tickets as $tiket)
        <div class="col-md-4 mb-4">
            <div class="card ticket-card h-100 text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-{{ $tiket->status == 'tersedia' ? 'success' : 'danger' }} rounded-pill">
                            {{ strtoupper($tiket->status) }}
                        </span>
                        <small class="text-white-50">ID: #{{ $tiket->id }}</small>
                    </div>
                    
                    <h4 class="card-title mb-1">{{ $tiket->title }}</h4>
                    <p class="text-white-50 mb-3"><i class="bi bi-geo-alt"></i> Stadium Arena, Jakarta</p>
                    
                    <div class="price-tag mb-4">
                        Rp {{ number_format($tiket->price, 0, ',', '.') }}
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('tickets.show', $tiket->id) }}" class="btn btn-sm btn-info w-100 rounded-pill">Detail</a>
                        <a href="{{ route('tickets.edit', $tiket->id) }}" class="btn btn-sm btn-warning w-100 rounded-pill">Edit</a>
                        
                        <form action="{{ route('tickets.destroy', $tiket->id) }}" method="POST" class="w-100" onsubmit="return confirm('Hapus tiket ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger w-100 rounded-pill">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h3 class="text-white-50">Belum ada tiket yang tersedia.</h3>
        </div>
        @endforelse
    </div>
</div>
@endsection
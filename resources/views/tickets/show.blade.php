@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        color: #fff;
        min-height: 100vh;
    }
    /* Container Tiket Utama */
    .ticket-container {
        max-width: 800px;
        margin: 50px auto;
        filter: drop-shadow(0 15px 35px rgba(0,0,0,0.5));
    }
    /* Desain Badan Tiket */
    .ticket-card {
        background: #fff;
        color: #333;
        display: flex;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
    }
    /* Bagian Kiri (Utama) */
    .ticket-main {
        padding: 40px;
        flex: 2;
        border-right: 2px dashed #ddd;
    }
    /* Bagian Kanan (Stub) */
    .ticket-stub {
        padding: 40px;
        flex: 1;
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    /* Efek Lubang Potongan Tiket */
    .ticket-card::before, .ticket-card::after {
        content: '';
        position: absolute;
        left: 66.6%;
        width: 30px;
        height: 30px;
        background: #1a1a2e; /* Sama dengan BG Body */
        border-radius: 50%;
        transform: translateX(-50%);
        z-index: 2;
    }
    .ticket-card::before { top: -15px; }
    .ticket-card::after { bottom: -15px; }

    .event-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        text-transform: uppercase;
        color: #1a1a2e;
        font-size: 2rem;
        margin-bottom: 10px;
    }
    .barcode {
        font-family: 'Libre Barcode 39', cursive; /* Opsional: pakai font barcode */
        font-size: 3rem;
        margin-top: 10px;
        letter-spacing: 5px;
    }
    .neon-badge {
        background: #ff00ff;
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: bold;
    }
</style>

<div class="container">
    <div class="ticket-container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-white-50"><i class="bi bi-ticket-perforated me-2"></i>Pratinjau Tiket</h3>
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="ticket-card">
            <div class="ticket-main">
                <div class="mb-3">
                    <span class="neon-badge">OFFICIAL TICKET</span>
                    <span class="ms-2 text-muted fw-bold">ID: #{{ $ticket->id }}</span>
                </div>
                
                <h1 class="event-title">{{ $ticket->title }}</h1>
                
                <div class="row mt-4">
                    <div class="col-6">
                        <small class="text-muted d-block text-uppercase">Harga</small>
                        <h4 class="fw-bold text-primary">Rp {{ number_format($ticket->price, 0, ',', '.') }}</h4>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block text-uppercase">Status</small>
                        <h4 class="fw-bold {{ $ticket->status == 'available' ? 'text-success' : 'text-danger' }}">
                            {{ $ticket->status == 'available' ? 'Tersedia' : 'Terjual' }}
                        </h4>
                    </div>
                </div>

                <div class="mt-4">
                    <small class="text-muted d-block text-uppercase">Informasi Tambahan</small>
                    <p class="text-dark">{{ $ticket->description ?? 'Tidak ada deskripsi tambahan untuk acara ini.' }}</p>
                </div>
            </div>

            <div class="ticket-stub">
                <div class="mb-3">
                    <small class="text-muted d-block">GATE</small>
                    <h2 class="fw-bold">A1</h2>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">SEAT</small>
                    <h2 class="fw-bold">GENERAL</h2>
                </div>
                <div class="barcode mt-auto">
                    ||||||||||||||||
                </div>
                <small class="text-muted">{{ $ticket->id }}-{{ Str::random(5) }}</small>
            </div>
        </div>

        <div class="text-center mt-5">
            <button onclick="window.print()" class="btn btn-info btn-lg rounded-pill px-5 fw-bold text-white shadow">
                <i class="bi bi-printer me-2"></i> CETAK TIKET
            </button>
            <div class="mt-3">
                <a href="{{ route('tickets.edit', $ticket->id) }}" class="text-warning text-decoration-none me-3">
                    <i class="bi bi-pencil"></i> Edit Informasi
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
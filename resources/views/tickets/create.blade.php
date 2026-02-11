@extends('layouts.app')

@section('content')
<style>
    /* Latar belakang gelap dengan gradasi ungu malam */
    body {
        background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        color: #fff;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }
    /* Kartu transparan (Glassmorphism) */
    .form-container {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 25px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
    }
    /* Styling Input */
    .form-control, .form-select {
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff !important;
        border-radius: 12px;
        padding: 12px 15px;
    }
    .form-control:focus, .form-select:focus {
        background-color: rgba(255, 255, 255, 0.12);
        border-color: #ff00ff; /* Neon Pink */
        box-shadow: 0 0 15px rgba(255, 0, 255, 0.4);
    }
    .form-label {
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #00d4ff; /* Neon Blue */
        text-transform: uppercase;
        font-size: 0.85rem;
    }
    /* Tombol Neon */
    .btn-publish {
        background: linear-gradient(45deg, #ff00ff, #00d4ff);
        border: none;
        color: white;
        font-weight: bold;
        letter-spacing: 1px;
        transition: 0.3s;
    }
    .btn-publish:hover {
        box-shadow: 0 0 25px rgba(0, 212, 255, 0.6);
        transform: translateY(-3px);
        color: white;
    }
    option {
        background-color: #1a1a2e;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold" style="text-shadow: 0 0 15px rgba(255, 255, 255, 0.3);">
                    🎟️ RILIS TIKET BARU
                </h1>
                <p class="text-white-50">Siapkan panggungmu dan mulai penjualan tiket konsermu sekarang.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 bg-danger text-white mb-4 shadow-lg" style="border-radius: 15px;">
                    <strong class="d-block mb-2">Ups! Ada kendala:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-container">
                <form action="{{ route('tickets.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="title" class="form-label">Nama Konser / Event</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Contoh: Java Jazz Festival 2024" value="{{ old('title') }}" required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="price" class="form-label">Harga Tiket</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-white border-secondary">Rp</span>
                                <input type="number" class="form-control" id="price" name="price" 
                                       placeholder="750000" value="{{ old('price') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status Penjualan</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="available" {{ old('status')=='available'?'selected':'' }}>Tersedia (Open Sale)</option>
                                <option value="sold" {{ old('status')=='sold'?'selected':'' }}>Habis (Sold Out)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Detail Acara & Benefit</label>
                        <textarea class="form-control" id="description" name="description" rows="5" 
                                  placeholder="Jelaskan guest star, lokasi, dan keuntungan tiket ini...">{{ old('description') }}</textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3">
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-light rounded-pill px-4 me-md-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-publish rounded-pill px-5 py-2">
                            Luncurkan Tiket Sekarang!
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
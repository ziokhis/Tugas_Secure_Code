@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        color: #fff;
        min-height: 100vh;
    }
    .edit-container {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 193, 7, 0.3); /* Border kuning tipis */
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    }
    .form-control, .form-select {
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff !important;
        border-radius: 10px;
    }
    .form-control:focus, .form-select:focus {
        background-color: rgba(255, 255, 255, 0.15);
        border-color: #ffc107; /* Warna Gold/Warning */
        box-shadow: 0 0 12px rgba(255, 193, 7, 0.4);
    }
    .form-label {
        font-weight: bold;
        color: #ffc107; /* Aksen Gold */
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
    .btn-update {
        background: linear-gradient(45deg, #ffc107, #ff8800);
        border: none;
        color: #000;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn-update:hover {
        box-shadow: 0 0 20px rgba(255, 193, 7, 0.6);
        transform: translateY(-2px);
        color: #000;
    }
    option {
        background-color: #1a1a2e;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex align-items-center mb-4">
                <div class="p-3 bg-warning rounded-3 me-3">
                    <i class="bi bi-pencil-square fs-3 text-dark"></i>
                </div>
                <div>
                    <h2 class="mb-0 fw-bold">KOREKSI DATA TIKET</h2>
                    <small class="text-white-50">Memperbarui informasi untuk ID: #{{ $ticket->id }}</small>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 bg-danger text-white mb-4 shadow-sm" style="border-radius: 12px;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li><i class="bi bi-exclamation-circle me-2"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="edit-container">
                <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="form-label">Nama Konser / Judul Event</label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title"
                               value="{{ old('title', $ticket->title) }}" required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="price" class="form-label">Harga Baru (Rp)</label>
                            <input type="number" class="form-control" id="price" name="price"
                                   value="{{ old('price', $ticket->price) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Update Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="available" {{ old('status', $ticket->status) == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                                <option value="sold" {{ old('status', $ticket->status) == 'sold' ? 'selected' : '' }}>Habis (Sold Out)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi Tambahan</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="4">{{ old('description', $ticket->description) }}</textarea>
                    </div>

                    <div class="d-flex gap-2 pt-3">
                        <button type="submit" class="btn btn-update px-5 rounded-pill">
                            SIMPAN PERUBAHAN
                        </button>
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-light px-4 rounded-pill">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>

            <div class="text-center mt-4">
                <p class="text-white-50 small italic">Hati-hati: Perubahan data akan langsung berdampak pada ketersediaan di sisi penonton.</p>
            </div>

        </div>
    </div>
</div>
@endsection
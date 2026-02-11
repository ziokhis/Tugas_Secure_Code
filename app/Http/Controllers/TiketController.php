<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    // Menampilkan semua tiket
    public function index()
    {
        $tickets = Tiket::all();
        return view('tickets.index', compact('tickets'));
    }

    // Menampilkan form tambah tiket
    public function create()
    {
        return view('tickets.create');
    }

    // Menyimpan tiket baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'status'      => 'required|in:available,sold',
        ]);

        Tiket::create($validated);

        return redirect()->route('tickets.index')
                         ->with('success', 'Tiket berhasil ditambahkan!');
    }

    // Menampilkan detail tiket
    public function show(Tiket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    // Menampilkan form edit tiket
    public function edit(Tiket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    // Update tiket
    public function update(Request $request, Tiket $ticket)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'status'      => 'required|in:available,sold',
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.index')
                         ->with('success', 'Tiket berhasil diupdate!');
    }

    // Hapus tiket
    public function destroy(Tiket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
                         ->with('success', 'Tiket berhasil dihapus!');
    }
}

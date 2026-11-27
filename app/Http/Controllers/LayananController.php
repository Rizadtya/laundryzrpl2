<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();
        return view('layanan.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:1000',
            'estimasi_waktu' => 'required|string|max:50',
        ]);
        Layanan::create($data);
        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:1000',
            'estimasi_waktu' => 'required|string|max:50',
        ]);
        $layanan->update($data);
        return back()->with('success', 'Layanan berhasil diubah.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
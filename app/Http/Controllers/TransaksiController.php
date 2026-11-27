<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('layanan')->latest()->get();
        $layanans = Layanan::all();
        $totalPendapatan = $transaksis->where('status', 'Selesai')->sum('total_harga');
        return view('dashboard', compact('transaksis', 'layanans', 'totalPendapatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'layanan_id' => 'required|exists:layanans,id',
            'berat_kg' => 'required|numeric|min:0.5',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $totalHarga = $layanan->harga_per_kg * $request->berat_kg;

        Transaksi::create([
            'layanan_id' => $layanan->id,
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'berat_kg' => $request->berat_kg,
            'total_harga' => $totalHarga,
            'status' => 'Proses',
        ]);

        return back()->with('success', 'Transaksi baru berhasil dicatat.');
    }

    public function markSelesai(Transaksi $transaksi)
    {
        $transaksi->update(['status' => 'Selesai']);
        return back()->with('success', 'Status laundry diperbarui menjadi Selesai.');
    }
}
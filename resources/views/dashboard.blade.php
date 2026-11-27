@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Rekap Transaksi Laundry</h1>
        <p class="text-sm text-slate-500">Catat pesanan baru dan pantau status pengerjaan</p>
    </div>
    <div class="bg-white border border-slate-200 px-5 py-3 rounded-xl shadow-sm">
        <span class="text-xs text-slate-500 block">Pendapatan (Status Selesai)</span>
        <span class="text-xl font-bold text-emerald-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
    </div>
</div>

<!-- Form Input Transaksi Baru -->
<div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-8">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Input Transaksi Baru</h2>
    <form action="{{ route('transaksi.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        @csrf
        <input type="text" name="nama_pelanggan" placeholder="Nama Pelanggan" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="no_hp" placeholder="No. HP (08xxx)" required class="border rounded-lg px-3 py-2 text-sm">
        <select name="layanan_id" required class="border rounded-lg px-3 py-2 text-sm">
            <option value="">-- Pilih Layanan --</option>
            @foreach($layanans as $l)
                <option value="{{ $l->id }}">{{ $l->nama_layanan }} (Rp {{ number_format($l->harga_per_kg, 0, ',', '.') }}/kg - {{ $l->estimasi_waktu }})</option>
            @endforeach
        </select>
        <input type="number" step="0.5" min="0.5" name="berat_kg" placeholder="Berat (Kg)" required class="border rounded-lg px-3 py-2 text-sm">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-4 py-2 text-sm">
            + Simpan Transaksi
        </button>
    </form>
</div>

<!-- Tabel Rekap Transaksi -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-slate-100 text-slate-700 border-b">
            <tr>
                <th class="p-3">Pelanggan</th>
                <th class="p-3">No. HP</th>
                <th class="p-3">Jenis Layanan</th>
                <th class="p-3">Berat</th>
                <th class="p-3">Total Tarif</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($transaksis as $t)
            <tr>
                <td class="p-3 font-medium">{{ $t->nama_pelanggan }}</td>
                <td class="p-3">{{ $t->no_hp }}</td>
                <td class="p-3">{{ $t->layanan->nama_layanan }} ({{ $t->layanan->estimasi_waktu }})</td>
                <td class="p-3">{{ $t->berat_kg }} kg</td>
                <td class="p-3 font-semibold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td class="p-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $t->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $t->status }}
                    </span>
                </td>
                <td class="p-3">
                    @if($t->status === 'Proses')
                    <form action="{{ route('transaksi.selesai', $t) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-lg">
                            Tandai Selesai
                        </button>
                    </form>
                    @else
                    <span class="text-xs text-slate-400">Sudah Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="p-6 text-center text-slate-400">Belum ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
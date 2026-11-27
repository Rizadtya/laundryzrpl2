@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold text-slate-800 mb-6">Data Layanan Laundry</h1>

<!-- Tambah Layanan -->
<div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-6">
    <h2 class="text-base font-semibold mb-3">Tambah Jenis Layanan</h2>
    <form action="{{ route('layanan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @csrf
        <input type="text" name="nama_layanan" placeholder="Nama (misal: Reguler)" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="number" name="harga_per_kg" placeholder="Harga per Kg (misal: 7000)" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="estimasi_waktu" placeholder="Estimasi (misal: 3-4 hari)" required class="border rounded-lg px-3 py-2 text-sm">
        <button type="submit" class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm font-medium hover:bg-blue-700">Tambah</button>
    </form>
</div>

<!-- Daftar & Edit/Hapus Layanan -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead class="bg-slate-100 border-b">
            <tr>
                <th class="p-3">Jenis Layanan</th>
                <th class="p-3">Harga / Kg</th>
                <th class="p-3">Estimasi Selesai</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($layanans as $l)
            <tr>
                <form action="{{ route('layanan.update', $l) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <td class="p-3"><input type="text" name="nama_layanan" value="{{ $l->nama_layanan }}" class="border rounded px-2 py-1 w-full"></td>
                    <td class="p-3"><input type="number" name="harga_per_kg" value="{{ $l->harga_per_kg }}" class="border rounded px-2 py-1 w-full"></td>
                    <td class="p-3"><input type="text" name="estimasi_waktu" value="{{ $l->estimasi_waktu }}" class="border rounded px-2 py-1 w-full"></td>
                    <td class="p-3 flex gap-2">
                        <button type="submit" class="bg-amber-500 text-white px-3 py-1 rounded text-xs">Ubah</button>
                </form>
                        <form action="{{ route('layanan.destroy', $l) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        </form>
                    </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
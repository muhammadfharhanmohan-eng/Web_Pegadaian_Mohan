@extends('layouts.app')

@section('title', 'Tambah Produk Gadai')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <form action="{{ route('layanan.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Kode Layanan</label>
                <input type="text" name="kode_layanan" value="{{ old('kode_layanan') }}" required placeholder="KCA-EMS" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Kategori Barang</label>
                <input type="text" name="kategori_barang" value="{{ old('kategori_barang') }}" required placeholder="Logam Mulia / Perhiasan" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Nama Layanan</label>
            <input type="text" name="nama_layanan" value="{{ old('nama_layanan') }}" required placeholder="Gadai Emas Reguler Mohan" class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Sewa Modal (%)</label>
                <input type="number" step="0.01" name="bunga_persen" value="{{ old('bunga_persen', '1.20') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Tenor (Hari)</label>
                <input type="number" name="tenor_hari" value="{{ old('tenor_hari', '120') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Maks. LTV (%)</label>
                <input type="number" step="0.01" name="ltv_persen" value="{{ old('ltv_persen', '85.00') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold px-5 py-2 rounded-lg">Simpan Produk</button>
            <a href="{{ route('layanan.index') }}" class="border border-slate-300 text-slate-700 text-sm font-semibold px-5 py-2 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection

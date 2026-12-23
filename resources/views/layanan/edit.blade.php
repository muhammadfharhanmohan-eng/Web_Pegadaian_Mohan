@extends('layouts.app')

@section('title', 'Edit Produk Gadai')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <form action="{{ route('layanan.update', $layanan) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Kode Layanan</label>
                <input type="text" name="kode_layanan" value="{{ old('kode_layanan', $layanan->kode_layanan) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Kategori Barang</label>
                <input type="text" name="kategori_barang" value="{{ old('kategori_barang', $layanan->kategori_barang) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Nama Layanan</label>
            <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Sewa Modal (%)</label>
                <input type="number" step="0.01" name="bunga_persen" value="{{ old('bunga_persen', $layanan->bunga_persen) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Tenor (Hari)</label>
                <input type="number" name="tenor_hari" value="{{ old('tenor_hari', $layanan->tenor_hari) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Maks. LTV (%)</label>
                <input type="number" step="0.01" name="ltv_persen" value="{{ old('ltv_persen', $layanan->ltv_persen) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold px-5 py-2 rounded-lg">Perbarui Produk</button>
            <a href="{{ route('layanan.index') }}" class="border border-slate-300 text-slate-700 text-sm font-semibold px-5 py-2 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection

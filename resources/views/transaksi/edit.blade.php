@extends('layouts.app')

@section('title', 'Edit Transaksi Gadai — ' . $transaksi->no_sbg)

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <form action="{{ route('transaksi.update', $transaksi) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nasabah</label>
                <select name="pelanggan_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach($pelanggans as $p)
                        <option value="{{ $p->id }}" @selected(old('pelanggan_id', $transaksi->pelanggan_id) == $p->id)>{{ $p->nama_lengkap }} ({{ $p->nik }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Produk & Tarif Gadai</label>
                <select name="layanan_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach($layanans as $l)
                        <option value="{{ $l->id }}" @selected(old('layanan_id', $transaksi->layanan_id) == $l->id)>{{ $l->kode_layanan }} — {{ $l->nama_layanan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold mb-1">Nama / Spesifikasi Barang Jaminan</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $transaksi->nama_barang) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Berat (Gram)</label>
                <input type="number" step="0.01" name="berat_gram" value="{{ old('berat_gram', $transaksi->berat_gram) }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nilai Taksiran (Rp)</label>
                <input type="number" name="nilai_taksiran" value="{{ old('nilai_taksiran', $transaksi->nilai_taksiran) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Pinjaman Pokok (Rp)</label>
                <input type="number" name="pinjaman_pokok" value="{{ old('pinjaman_pokok', $transaksi->pinjaman_pokok) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Tanggal Gadai</label>
                <input type="date" name="tanggal_gadai" value="{{ old('tanggal_gadai', $transaksi->tanggal_gadai?->toDateString()) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', $transaksi->tanggal_jatuh_tempo?->toDateString()) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Status Transaksi</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['aktif' => 'Aktif', 'jatuh_tempo' => 'Jatuh Tempo', 'lunas' => 'Lunas', 'lelang' => 'Lelang'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $transaksi->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Catatan Penaksir</label>
            <textarea name="catatan" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('catatan', $transaksi->catatan) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold px-5 py-2 rounded-lg">Simpan Perubahan</button>
            <a href="{{ route('transaksi.index') }}" class="border border-slate-300 text-slate-700 text-sm font-semibold px-5 py-2 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Produk & Tarif Gadai')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-bold text-slate-900 text-sm">Daftar Produk Layanan Pegadaian Mohan</h2>
        <a href="{{ route('layanan.create') }}" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">+ Tambah Produk</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Nama Layanan</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Sewa Modal</th>
                    <th class="px-5 py-3">Tenor</th>
                    <th class="px-5 py-3">Maks. LTV</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($layanans as $l)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-bold text-emerald-900">{{ $l->kode_layanan }}</td>
                        <td class="px-5 py-3 font-semibold">{{ $l->nama_layanan }}</td>
                        <td class="px-5 py-3">{{ $l->kategori_barang }}</td>
                        <td class="px-5 py-3">{{ $l->bunga_persen }}%</td>
                        <td class="px-5 py-3">{{ $l->tenor_hari }} hari</td>
                        <td class="px-5 py-3">{{ $l->ltv_persen }}%</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('layanan.edit', $l) }}" class="text-xs font-semibold text-amber-700 hover:underline">Edit</a>
                            <form action="{{ route('layanan.destroy', $l) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

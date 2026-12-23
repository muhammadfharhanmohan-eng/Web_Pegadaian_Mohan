@extends('layouts.app')

@section('title', 'Dashboard Operasional')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Pinjaman Pokok Aktif</div>
        <div class="text-2xl font-extrabold text-emerald-900 mt-2">Rp {{ number_format($totalPinjamanAktif, 0, ',', '.') }}</div>
        <div class="text-xs text-emerald-700 mt-1">Status gadai berjalan</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Total Nasabah</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ $totalPelanggan }}</div>
        <div class="text-xs text-slate-500 mt-1">Terverifikasi KTP/NIK</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Produk & Tarif Gadai</div>
        <div class="text-2xl font-extrabold text-amber-600 mt-2">{{ $totalLayanan }}</div>
        <div class="text-xs text-slate-500 mt-1">Emas, Elektronik, BPKB</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold text-slate-500 uppercase">Jatuh Tempo</div>
        <div class="text-2xl font-extrabold text-rose-600 mt-2">{{ $totalJatuhTempo }}</div>
        <div class="text-xs text-slate-500 mt-1">Perlu follow-up / perpanjangan</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-bold text-slate-900 text-sm">Transaksi Gadai Terbaru</h2>
        <a href="{{ route('transaksi.index') }}" class="text-xs font-semibold text-emerald-800 hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">No. SBG</th>
                    <th class="px-5 py-3">Nasabah</th>
                    <th class="px-5 py-3">Barang Jaminan</th>
                    <th class="px-5 py-3">Pinjaman</th>
                    <th class="px-5 py-3">Jatuh Tempo</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentTransaksis as $t)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-semibold text-emerald-900">{{ $t->no_sbg }}</td>
                        <td class="px-5 py-3">{{ $t->pelanggan->nama_lengkap ?? '-' }}</td>
                        <td class="px-5 py-3">{{ $t->nama_barang }}</td>
                        <td class="px-5 py-3 font-semibold">Rp {{ number_format($t->pinjaman_pokok, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $t->tanggal_jatuh_tempo?->format('d/m/Y') }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                @if($t->status === 'aktif') bg-emerald-100 text-emerald-800
                                @elseif($t->status === 'lunas') bg-sky-100 text-sky-800
                                @elseif($t->status === 'jatuh_tempo') bg-amber-100 text-amber-800
                                @else bg-rose-100 text-rose-800 @endif">
                                {{ strtoupper(str_replace('_', ' ', $t->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada transaksi gadai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

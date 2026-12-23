@extends('layouts.app')

@section('title', 'Data Nasabah')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap gap-3 items-center justify-between">
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, NIK, No. HP..." class="border rounded-lg px-3 py-1.5 text-sm">
            <button class="bg-slate-800 text-white text-xs font-semibold px-3.5 py-1.5 rounded-lg">Cari</button>
        </form>
        <a href="{{ route('pelanggan.create') }}" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">+ Daftar Nasabah</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">NIK</th>
                    <th class="px-5 py-3">Nama Lengkap</th>
                    <th class="px-5 py-3">No. HP</th>
                    <th class="px-5 py-3">Pekerjaan</th>
                    <th class="px-5 py-3">Alamat</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pelanggans as $p)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs">{{ $p->nik }}</td>
                        <td class="px-5 py-3 font-semibold">{{ $p->nama_lengkap }}</td>
                        <td class="px-5 py-3">{{ $p->no_hp }}</td>
                        <td class="px-5 py-3">{{ $p->pekerjaan ?? '-' }}</td>
                        <td class="px-5 py-3 text-slate-600 max-w-xs truncate">{{ $p->alamat }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('pelanggan.edit', $p) }}" class="text-xs font-semibold text-amber-700 hover:underline">Edit</a>
                            <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus nasabah ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada data nasabah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $pelanggans->links() }}</div>
</div>
@endsection

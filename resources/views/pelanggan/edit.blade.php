@extends('layouts.app')

@section('title', 'Edit Data Nasabah')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">NIK (16 Digit)</label>
                <input type="text" name="nik" value="{{ old('nik', $pelanggan->nik) }}" required maxlength="16" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pelanggan->nama_lengkap) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Pekerjaan</label>
                <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $pelanggan->pekerjaan) }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Alamat Domisili</label>
            <textarea name="alamat" rows="3" required class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold px-5 py-2 rounded-lg">Perbarui Nasabah</button>
            <a href="{{ route('pelanggan.index') }}" class="border border-slate-300 text-slate-700 text-sm font-semibold px-5 py-2 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection

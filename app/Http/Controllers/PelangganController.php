<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $pelanggans = Pelanggan::when($q, function ($query) use ($q) {
                $query->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('pelanggans', 'q'));
    }

    public function create(): View
    {
        return view('pelanggan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'digits:16', 'unique:pelanggans,nik'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:25'],
            'alamat' => ['required', 'string', 'max:400'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
        ]);

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Data nasabah berhasil didaftarkan.');
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'digits:16', 'unique:pelanggans,nik,' . $pelanggan->id],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:25'],
            'alamat' => ['required', 'string', 'max:400'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data nasabah berhasil dihapus.');
    }
}

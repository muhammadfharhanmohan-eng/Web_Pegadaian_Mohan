<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        $layanans = Layanan::orderBy('kode_layanan')->get();
        return view('layanan.index', compact('layanans'));
    }

    public function create(): View
    {
        return view('layanan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_layanan' => ['required', 'string', 'max:20', 'unique:layanans,kode_layanan'],
            'nama_layanan' => ['required', 'string', 'max:120'],
            'kategori_barang' => ['required', 'string', 'max:80'],
            'bunga_persen' => ['required', 'numeric', 'min:0', 'max:100'],
            'tenor_hari' => ['required', 'integer', 'min:7', 'max:365'],
            'ltv_persen' => ['required', 'numeric', 'min:1', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        Layanan::create($validated);

        return redirect()->route('layanan.index')->with('success', 'Produk layanan gadai berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'kode_layanan' => ['required', 'string', 'max:20', 'unique:layanans,kode_layanan,' . $layanan->id],
            'nama_layanan' => ['required', 'string', 'max:120'],
            'kategori_barang' => ['required', 'string', 'max:80'],
            'bunga_persen' => ['required', 'numeric', 'min:0', 'max:100'],
            'tenor_hari' => ['required', 'integer', 'min:7', 'max:365'],
            'ltv_persen' => ['required', 'numeric', 'min:1', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $layanan->update($validated);

        return redirect()->route('layanan.index')->with('success', 'Produk layanan gadai berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        $layanan->delete();
        return redirect()->route('layanan.index')->with('success', 'Produk layanan gadai dihapus.');
    }
}

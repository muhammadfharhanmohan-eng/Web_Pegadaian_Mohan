<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $transaksis = Transaksi::with(['pelanggan', 'layanan'])
            ->when($status && in_array($status, ['aktif', 'lunas', 'jatuh_tempo', 'lelang'], true), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksis', 'status'));
    }

    public function create(): View
    {
        $pelanggans = Pelanggan::orderBy('nama_lengkap')->get();
        $layanans = Layanan::orderBy('kode_layanan')->get();
        return view('transaksi.create', compact('pelanggans', 'layanans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'layanan_id' => ['required', 'exists:layanans,id'],
            'nama_barang' => ['required', 'string', 'max:160'],
            'berat_gram' => ['nullable', 'numeric', 'min:0'],
            'nilai_taksiran' => ['required', 'numeric', 'min:10000'],
            'pinjaman_pokok' => ['required', 'numeric', 'min:10000'],
            'tanggal_gadai' => ['required', 'date'],
            'status' => ['required', 'in:aktif,lunas,jatuh_tempo,lelang'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $layanan = Layanan::findOrFail($validated['layanan_id']);
        $tanggalGadai = \Carbon\Carbon::parse($validated['tanggal_gadai']);
        $tanggalJatuhTempo = $tanggalGadai->copy()->addDays((int) $layanan->tenor_hari);

        $estimasiSewaModal = round($validated['pinjaman_pokok'] * ($layanan->bunga_persen / 100), 2);
        $noSbg = 'SBG-MHN-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        Transaksi::create([
            'no_sbg' => $noSbg,
            'pelanggan_id' => $validated['pelanggan_id'],
            'layanan_id' => $validated['layanan_id'],
            'nama_barang' => $validated['nama_barang'],
            'berat_gram' => $validated['berat_gram'] ?? 0,
            'nilai_taksiran' => $validated['nilai_taksiran'],
            'pinjaman_pokok' => $validated['pinjaman_pokok'],
            'estimasi_sewa_modal' => $estimasiSewaModal,
            'tanggal_gadai' => $tanggalGadai->toDateString(),
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo->toDateString(),
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('transaksi.index')->with('success', "Transaksi gadai {$noSbg} berhasil diterbitkan.");
    }

    public function edit(Transaksi $transaksi): View
    {
        $pelanggans = Pelanggan::orderBy('nama_lengkap')->get();
        $layanans = Layanan::orderBy('kode_layanan')->get();
        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'layanans'));
    }

    public function update(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'layanan_id' => ['required', 'exists:layanans,id'],
            'nama_barang' => ['required', 'string', 'max:160'],
            'berat_gram' => ['nullable', 'numeric', 'min:0'],
            'nilai_taksiran' => ['required', 'numeric', 'min:10000'],
            'pinjaman_pokok' => ['required', 'numeric', 'min:10000'],
            'tanggal_gadai' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date'],
            'status' => ['required', 'in:aktif,lunas,jatuh_tempo,lelang'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $layanan = Layanan::findOrFail($validated['layanan_id']);
        $estimasiSewaModal = round($validated['pinjaman_pokok'] * ($layanan->bunga_persen / 100), 2);

        $transaksi->update([
            'pelanggan_id' => $validated['pelanggan_id'],
            'layanan_id' => $validated['layanan_id'],
            'nama_barang' => $validated['nama_barang'],
            'berat_gram' => $validated['berat_gram'] ?? 0,
            'nilai_taksiran' => $validated['nilai_taksiran'],
            'pinjaman_pokok' => $validated['pinjaman_pokok'],
            'estimasi_sewa_modal' => $estimasiSewaModal,
            'tanggal_gadai' => $validated['tanggal_gadai'],
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('transaksi.index')->with('success', "Transaksi {$transaksi->no_sbg} berhasil diperbarui.");
    }

    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Data transaksi gadai berhasil dihapus.');
    }
}

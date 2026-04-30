<?php

namespace App\Http\Controllers;

use App\Models\Perlengkapan;
use Illuminate\Http\Request;

class PerlengkapanController extends Controller
{
    // PBI-027: CRUD perlengkapan
    public function index()
    {
        $perlengkapan = Perlengkapan::orderBy('is_berbayar')->orderBy('nama')->get();
        return view('perlengkapan.index', compact('perlengkapan'));
    }

    public function create()
    {
        return view('perlengkapan.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'deskripsi'   => 'nullable|string|max:255',
            'is_berbayar' => 'required|in:0,1',
            'harga'       => 'required_if:is_berbayar,1|numeric|min:0',
        ], [
            'nama.required'      => 'Nama perlengkapan wajib diisi.',
            'harga.required_if'  => 'Harga wajib diisi untuk perlengkapan berbayar.',
        ]);

        Perlengkapan::create([
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'is_berbayar' => $request->is_berbayar,
            'harga'       => $request->is_berbayar ? $request->harga : 0,
            'is_tersedia' => true,
        ]);

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Perlengkapan berhasil ditambahkan.');
    }

    public function edit(Perlengkapan $perlengkapan)
    {
        return view('perlengkapan.form', ['item' => $perlengkapan]);
    }

    public function update(Request $request, Perlengkapan $perlengkapan)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'deskripsi'   => 'nullable|string|max:255',
            'is_berbayar' => 'required|in:0,1',
            'harga'       => 'required_if:is_berbayar,1|numeric|min:0',
        ]);

        $perlengkapan->update([
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'is_berbayar' => $request->is_berbayar,
            'harga'       => $request->is_berbayar ? $request->harga : 0,
        ]);

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Perlengkapan berhasil diperbarui.');
    }

    // PBI-028: Update status ketersediaan
    public function toggleStatus(Perlengkapan $perlengkapan)
    {
        $perlengkapan->update(['is_tersedia' => !$perlengkapan->is_tersedia]);
        return back()->with('success', 'Status perlengkapan berhasil diperbarui.');
    }

    public function destroy(Perlengkapan $perlengkapan)
    {
        $perlengkapan->delete();
        return redirect()->route('perlengkapan.index')
            ->with('success', 'Perlengkapan berhasil dihapus.');
    }
}

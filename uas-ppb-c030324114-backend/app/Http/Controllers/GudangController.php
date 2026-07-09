<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    // ❌ TIDAK ADA CONSTRUCTOR DENGAN MIDDLEWARE!

    public function index()
    {
        $gudangs = Gudang::latest()->paginate(10);
        return view('gudang.index', compact('gudangs'));
    }

    public function create()
    {
        return view('gudang.create');
    }

    public function store(Request $request)
    {
        \Log::info('STORE DIPANGGIL!');

        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'jenis_gudang' => 'required|string|max:255',
            'luas' => 'required|numeric|min:0',
            'volume' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $gudang = Gudang::create($validated);

        \Log::info('Data tersimpan! ID: ' . $gudang->id);

        return redirect('/gudang')->with('success', 'Data gudang berhasil ditambahkan.');
    }

    public function edit(Gudang $gudang)
    {
        return view('gudang.edit', compact('gudang'));
    }

    public function update(Request $request, Gudang $gudang)
    {
        \Log::info('UPDATE DIPANGGIL! ID: ' . $gudang->id);

        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'jenis_gudang' => 'required|string|max:255',
            'luas' => 'required|numeric|min:0',
            'volume' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $gudang->update($validated);

        return redirect('/gudang')->with('success', 'Data gudang berhasil diperbarui.');
    }

    public function destroy(Gudang $gudang)
    {
        \Log::info('DESTROY DIPANGGIL! ID: ' . $gudang->id);

        $gudang->delete();

        return redirect('/gudang')->with('success', 'Data gudang berhasil dihapus.');
    }

    public function show(Gudang $gudang)
    {
        return view('gudang.show', compact('gudang'));
    }
}
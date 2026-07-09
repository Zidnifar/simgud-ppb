<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    public function index()
    {
        return response()->json(Gudang::latest()->get());
    }

    public function show($id)
    {
        $gudang = Gudang::findOrFail($id);
        return response()->json($gudang);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'jenis_gudang' => 'required|string|max:255',
            'luas' => 'required|numeric|min:0',
            'volume' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $gudang = Gudang::create($validated);

        return response()->json($gudang, 201);
    }

    public function update(Request $request, $id)
    {
        $gudang = Gudang::findOrFail($id);

        $validated = $request->validate([
            'nama_gudang' => 'sometimes|required|string|max:255',
            'jenis_gudang' => 'sometimes|required|string|max:255',
            'luas' => 'sometimes|required|numeric|min:0',
            'volume' => 'sometimes|required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $gudang->update($validated);

        return response()->json($gudang);
    }

    public function destroy($id)
    {
        $gudang = Gudang::findOrFail($id);
        $gudang->delete();

        return response()->json(['message' => 'Data gudang berhasil dihapus']);
    }
}

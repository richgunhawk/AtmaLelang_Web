<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        return response()->json(Penjualan::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_barang' => 'required|integer',
        ]);

        $penjualan = Penjualan::create($data);
        return response()->json($penjualan, 201);
    }

    public function show(Penjualan $penjualan)
    {
        return response()->json($penjualan, 200);
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $data = $request->validate([
            'id_barang' => 'integer',
        ]);

        $penjualan->update($data);
        return response()->json($penjualan, 200);
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        return response()->json(null, 204);
    }
}

<?php

namespace App\Http\Controllers;


use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        return response()->json(Pembayaran::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_lelang' => 'required|integer',
            'jumlah_bayar' => 'required|numeric',
            'tanggal_pembayaran' => 'required|date',
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $pembayaran = Pembayaran::create($data);
        return response()->json($pembayaran, 201);
    }

    public function show(Pembayaran $pembayaran)
    {
        return response()->json($pembayaran, 200);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'id_lelang' => 'integer',
            'jumlah_bayar' => 'numeric',
            'tanggal_pembayaran' => 'date',
            'metode_pembayaran' => 'string|max:50',
        ]);

        $pembayaran->update($data);
        return response()->json($pembayaran, 200);
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return response()->json(null, 204);
    }
}

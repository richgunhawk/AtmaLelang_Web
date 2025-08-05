<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lelang;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LelangController extends Controller
{
    public function index()
    {
        $now = Carbon::now('Asia/Jakarta');
        $lelangs = Lelang::with('barang')->get();

        // Menentukan lelang yang sedang berlangsung
        $liveAuctions = $lelangs->filter(function ($lelang) use ($now) {
            $start = Carbon::parse($lelang->barang->waktu_mulai);
            $end = Carbon::parse($lelang->barang->waktu_selesai);

            // Lelang dianggap live jika waktu sekarang antara waktu mulai dan waktu selesai
            return $now->between($start, $end) || $now->greaterThanOrEqualTo($start) && $now->lessThanOrEqualTo($end);
        });

        // Menentukan lelang yang akan datang
        $upcomingAuctions = $lelangs->filter(function ($lelang) use ($now) {
            $start = Carbon::parse($lelang->barang->waktu_mulai);
            return $now->lt($start);
        });
        
        $upcomingAuctions = $upcomingAuctions->values(); 

        return response()->json([
            'live_auctions' => $liveAuctions->map(function ($lelang) {
                return [
                    'nama_barang' => $lelang->barang->nama_barang,
                    'current_bid' => $lelang->current_bid,
                    'start_in' => Carbon::parse($lelang->barang->waktu_mulai)->toIso8601String(),
                    'time_remaining' => Carbon::parse($lelang->barang->waktu_selesai)->toIso8601String(),
                    'foto' => $lelang->barang->gambar_barang,
                ];
            }),
            'upcoming_auctions' => $upcomingAuctions->map(function ($lelang) {
                return [
                    'nama_barang' => $lelang->barang->nama_barang,
                    'current_bid' => $lelang->current_bid,
                    'start_in' => Carbon::parse($lelang->barang->waktu_mulai)->toIso8601String(),
                    'foto' => $lelang->barang->gambar_barang,
                ];
            }),
        ], 200);
    }

    public function getLelang()
    {
        $now = Carbon::now('Asia/Jakarta');
        $lelangs = Lelang::with('barang')->get();

        // Menentukan lelang yang sedang berlangsung
        $liveAuctions = $lelangs->filter(function ($lelang) use ($now) {
            $start = Carbon::parse($lelang->barang->waktu_mulai);
            $end = Carbon::parse($lelang->barang->waktu_selesai);

            // Lelang dianggap live jika waktu sekarang antara waktu mulai dan waktu selesai
            return $now->between($start, $end) || ($now->greaterThanOrEqualTo($start) && $now->lessThanOrEqualTo($end));
        });

        // Menentukan lelang yang akan datang
        $upcomingAuctions = $lelangs->filter(function ($lelang) use ($now) {
            $start = Carbon::parse($lelang->barang->waktu_mulai);
            return $now->lt($start);
        });

        $upcomingAuctions = $upcomingAuctions->values();

        return [
            'live_auctions' => $liveAuctions->map(function ($lelang) {
                return [
                    'nama_barang' => $lelang->barang->nama_barang,
                    'current_bid' => $lelang->current_bid,
                    'start_in' => Carbon::parse($lelang->barang->waktu_mulai)->toIso8601String(),
                    'time_remaining' => Carbon::parse($lelang->barang->waktu_selesai)->toIso8601String(),
                    'foto' => $lelang->barang->gambar_barang,
                    'pemenang' => $lelang->status_pemenang,  // Menambahkan informasi pemenang
                ];
            }),
            'upcoming_auctions' => $upcomingAuctions->map(function ($lelang) {
                return [
                    'nama_barang' => $lelang->barang->nama_barang,
                    'current_bid' => $lelang->current_bid,
                    'start_in' => Carbon::parse($lelang->barang->waktu_mulai)->toIso8601String(),
                    'foto' => $lelang->barang->gambar_barang,
                ];
            }),
        ];
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_barang' => 'required|integer|exists:barangs,id', // Validate that the barang exists
        ]);

        // Ambil data barang berdasarkan id_barang
        $barang = Barang::findOrFail($request->id_barang);

        // Simpan data lelang dengan current_bid sama dengan harga_barang
        $lelang = Lelang::create([
            'id_barang' => $request->id_barang,
            'id_pengguna' => null, // Diisi nanti sesuai kebutuhan
            'current_bid' => $barang->harga_barang, // Ambil harga_barang sebagai current_bid
            'tanggal_bid' => now(),
            'status_pemenang' => 'Belum Ada',
            'gambar_barang' => $barang->gambar_barang,
        ]);

        // Mengembalikan response JSON
        return response()->json([
            'message' => 'Data lelang berhasil disimpan',
            'data' => $lelang
        ], 201);
    }


    public function show($id)
    {
        $lelang = Lelang::with('barang')->findOrFail($id);
    
        // Mengirimkan data ke view
        return view('detail_barang', compact('lelang'));
    }

    public function update(Request $request, Lelang $lelang)
    {
        $data = $request->validate([
            'id_barang' => 'integer',
            'id_user' => 'integer',
            'current_bid' => 'numeric',
            'tanggal_bid' => 'date',
            'status_pemenang' => 'string|max:50',
        ]);

        $lelang->update($data);
        return response()->json($lelang, 200);
    }

    public function destroy(Lelang $lelang)
    {
        $lelang->delete();
        return response()->json(null, 204);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return response()->json($barangs);
    }

    public function show($id)
    {
        $barang = Barang::with('lelangs')->findOrFail($id);
        return view('detail_barang', compact('barang'));
    }

  
    public function jualAPI(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
            'gambar_barang' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi_barang' => 'nullable|string',
            'kondisi_barang' => 'required|in:Sangat Baik,Baik,Normal,Lecet Pemakaian,Rusak',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
        ]);

        // if ($request->hasFile('gambar_barang')) {
        //     $imageName = time() . '.' . $request->file('gambar_barang')->extension();

        //     $path = $request->file('gambar_barang')->storeAs('uploads', $imageName, 'public');
        // }

        if ($request->hasFile('gambar_barang')) {
            $imageName = time() . '.' . $request->file('gambar_barang')->extension();
        
            // Simpan gambar ke folder public/uploads
            $request->file('gambar_barang')->move(public_path('uploads'), $imageName);
        }

        $barang = $request->user()->barangs()->create([
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang,
            'gambar_barang' => $imageName ?? null,
            'deskripsi_barang' => $request->deskripsi_barang,
            'kondisi_barang' => $request->kondisi_barang,
            'waktu_mulai' => $request->waktu_mulai,   
            'waktu_selesai' => $request->waktu_selesai,
        ]);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data' => $barang,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
            'gambar_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi_barang' => 'nullable|string',
            'kondisi_barang' => 'required|in:Sangat Baik,Baik,Normal,Lecet Pemakaian,Rusak',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
        ]);

        $barang = Barang::find($id);

        $barang->nama_barang = $request->nama_barang;
        $barang->harga_barang = $request->harga_barang;
        $barang->deskripsi_barang = $request->deskripsi_barang;
        $barang->kondisi_barang = $request->kondisi_barang;
        $barang->waktu_mulai = $request->waktu_mulai;     
        $barang->waktu_selesai = $request->waktu_selesai;

        if ($request->hasFile('gambar_barang')) {
            if ($barang->gambar_barang && file_exists(storage_path('app/public/uploads/' . $barang->gambar_barang))) {
                unlink(storage_path('app/public/uploads/' . $barang->gambar_barang));
            }

            $imageName = time() . '.' . $request->file('gambar_barang')->extension();

            $path = $request->file('gambar_barang')->storeAs('uploads', $imageName, 'public');
            $barang->gambar_barang = $imageName;
        }

        $barang->save();

        return response()->json([
            'message' => 'Barang berhasil diperbarui',
            'data' => $barang,
        ]);
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);

        if ($barang->gambar_barang && file_exists(storage_path('app/public/uploads/' . $barang->gambar_barang))) {
            unlink(storage_path('app/public/uploads/' . $barang->gambar_barang));
        }

        $barang->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus',
        ]);
    }
}

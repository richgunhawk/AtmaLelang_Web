<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Models\Pengguna;
use App\Models\Barang;
use App\Models\dataLelang;
use App\Models\Lelang;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    public function index(): View
    {
        $pengguna = Pengguna::get();
        return view('admin.dataPengguna', compact('pengguna'));
    }
    public function dataBarang(): View
    {
        $barang = Barang::get();
        return view('admin.dataBarang', compact('barang'));
    }
    public function dataLelang(): View
    {
        $dataLelang = Lelang::get();
        return view('admin.dataLelang', compact('dataLelang'));
    }
}
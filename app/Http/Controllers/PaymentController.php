<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    public function index()
    {
        $item = [
            'name' => 'Power Bank Mode GOD',
            'price' => 200000,
            'image' => '/path/to/image.jpg',
        ];
        $address = "Jl. Pegangsaat Timur No.04, RT.01/RW.01, Kab. bebas, DI Yogyakarta, ID 33212";

        return view('payment', compact('item', 'address'));
    }

    public function paymentSuccess(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $waktuPembayaran = date('Y-m-d H:i:s');

        return redirect()->route('payment.showSuccess')->with('waktuPembayaran', $waktuPembayaran);
    }
    
    public function showPaymentSuccess()
    {
        $waktuPembayaran = session('waktuPembayaran', 'Waktu pembayaran tidak tersedia.');

        return view('berhasilPayment', compact('waktuPembayaran'));
    }
}


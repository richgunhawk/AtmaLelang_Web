<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lelang extends Model
{
    use HasFactory;

    protected $table = 'lelangs';
    // protected $primaryKey = 'id_lelang';
    protected $fillable = [
        'id_barang', 'id_pengguna', 'current_bid', 
        'tanggal_bid', 'status_pemenang', 'gambar_barang'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_lelang');
    }
}

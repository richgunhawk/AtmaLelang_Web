<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';
    // protected $primaryKey = 'id_pembayaran';
    protected $fillable = ['id_lelang', 'jumlah_bayar', 'tanggal_pembayaran', 'metode_pembayaran'];

    public function lelang()
    {
        return $this->belongsTo(Lelang::class, 'id_lelang');
    }
}

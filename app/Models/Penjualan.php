<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';
    // protected $primaryKey = 'id_penjualan';
    protected $fillable = ['id_barang'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}

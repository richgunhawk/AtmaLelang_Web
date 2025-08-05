<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pengguna; // Import model Pengguna

class Barang extends Model 
{
    use HasFactory;

    protected $table = 'barangs';
    
    protected $fillable = [
        'nama_barang',
        'harga_barang',
        'gambar_barang',
        'deskripsi_barang',
        'kondisi_barang',
        'id_pengguna', 
    ];

    // Nonaktifkan timestamps jika kolom created_at dan updated_at tidak ada
    public $timestamps = false;

    /**
     * Relasi ke tabel Penggunas (User yang menjual barang)
     * Barang dimiliki oleh satu Pengguna.
     */
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }
    public function lelangs()
    {
        return $this->hasMany(Lelang::class, 'id_barang');
    }

}

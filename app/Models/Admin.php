<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Model
{
    use HasApiTokens;

    protected $fillable = ['username', 'password'];

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function penjualan() {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }

    public function barang() {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}


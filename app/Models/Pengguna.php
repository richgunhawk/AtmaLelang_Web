<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Model implements AuthenticatableContract
{
    use HasFactory;
    use HasApiTokens, Authenticatable;

    protected $table = 'penggunas';

    protected $fillable = [
        'username',
        'email',
        'no_telp',
        'alamat',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'id_pengguna');
    }

    public function lelangs()
    {
        return $this->hasMany(Lelang::class, 'id_pengguna');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nama', 
        'jenis_kelamin',
        'alamat',
        'no_telp'
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}
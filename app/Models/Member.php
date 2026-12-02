<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'nis_nim',
        'nama',
        'email',
        'no_hp',
        'alamat',
        'foto', // baris baru: mengizinkan kolom foto diisi
    ];
}

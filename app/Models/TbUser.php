<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbUser extends Model
{
    protected $table = 'tb_users';

    protected $fillable = [
        'nama_petugas',
        'email',
        'password',
        'jabatan',
        'aktif',
    ];

    protected $hidden = ['password'];
}

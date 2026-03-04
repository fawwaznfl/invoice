<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'email',
        'website'
    ];

    public function divisis()
    {
        return $this->hasMany(Divisi::class);
    }
}


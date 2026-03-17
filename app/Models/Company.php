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
        'website',
        'logo'
    ];

    public function divisis()
    {
        return $this->hasMany(Divisi::class);
    }
    
    public function jasaKirims()
    {
        return $this->hasMany(JasaKirim::class);
    }
}


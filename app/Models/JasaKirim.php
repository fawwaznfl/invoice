<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JasaKirim extends Model
{
    protected $fillable = [
        'company_id',
        'nama_jasa_kirim'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
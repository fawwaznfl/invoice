<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $fillable = [
        'company_id',
        'nama',
        'deskripsi',
        'create_by',
        'update_by'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

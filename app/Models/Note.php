<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'company_id',
        'category_note',
        'catatan'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

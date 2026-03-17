<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{

    protected $fillable = [
        'company_id',
        'progres_pertama',
        'progres_kedua',
        'progres_ketiga',
        'progres_keempat',
        'progres_kelima',
        'progres_keenam',
        'progres_ketujuh',
        'progres_kedelapan',
        'progres_kesembilan',
        'progres_kesepuluh',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function steps()
    {
        return $this->hasMany(OrderStatusStep::class)->orderBy('urutan');
    }
}

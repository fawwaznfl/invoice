<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusStep extends Model
{
    protected $fillable = [
        'order_status_id',
        'nama_progres',
        'urutan'
    ];

    public function status()
    {
        return $this->belongsTo(OrderStatus::class,'order_status_id');
    }
}
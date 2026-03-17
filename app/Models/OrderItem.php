<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'nama_produk',
        'ukuran',
        'harga',
        'qty',
        'subtotal',
        'catatan_produk',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
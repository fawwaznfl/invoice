<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'company_id',
        'nama_pembeli',
        'alamat',
        'telepon',
        'nama_penjual',
        'divisi_id',
        'no_pesanan',
        'metode_pembayaran',
        'jasa_kirim',
        'sub_total',
        'nama_status',
        'note_id',
        'bukti_transfer',
        'foto_pengiriman',
        'foto_penerimaan'

    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class);
    }

    public function note()
    {
        return $this->belongsTo(\App\Models\Note::class);
    }
}
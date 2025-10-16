<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_no',
        'id_user',
        'total',
        'shipping_address',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_order');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'id_order');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'id_order');
    }
}

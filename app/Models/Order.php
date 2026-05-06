<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'total',
        'status',
        'order_date'
    ];

    // Un pedido pertenece a un cliente
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Un pedido tiene muchos productos
    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}
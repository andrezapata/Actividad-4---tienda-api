<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'phone',
        'address',
        'birthdate'
    ];

    // Un cliente tiene muchos pedidos
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
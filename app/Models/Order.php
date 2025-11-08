<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'pizza_id',
        'payment_method',
        'total',
        'currency',
        'name',
        'address',
        'contact_number',
    ];

    protected $casts = [
        'total' => 'integer',
    ];
    public function pizza()
    {
        return $this->belongsTo(Pizza::class);
    }

    public function toppings()
    {
        return $this->belongsToMany(Topping::class, 'order_topping');
    }
}

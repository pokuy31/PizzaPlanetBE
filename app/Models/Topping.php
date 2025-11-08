<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topping extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'slug',
        'price',
    ];

    protected $casts = [
        'price' => 'integer',
    ];

    public function pizzas()
    {
        return $this->belongsToMany(Pizza::class)->withPivot([]);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_topping');
    }
}

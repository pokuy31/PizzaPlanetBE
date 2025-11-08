<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pizza extends Model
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

    public function toppings()
    {
        return $this->belongsToMany(Topping::class)->withPivot([]);
    }
}


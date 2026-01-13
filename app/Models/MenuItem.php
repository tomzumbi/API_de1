<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'image_url',
        'preparation_time',
        'is_vegetarian',
        'is_spicy',
        'is_available',
        'rating'
    ];
}

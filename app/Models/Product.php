<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'price',
        'quantity', // <--- MAKE SURE THIS IS HERE
        'ram',
        'storage',
        'image',
        'is_featured',
        'description',
    ];
}

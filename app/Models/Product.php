<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'category', 'description', 'owner', 'address',
        'image', 'gallery', 'whatsapp', 'phone', 'map',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];
}

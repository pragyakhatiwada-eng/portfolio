<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'author',
        'category',
        'price',
        'description',
        'cover_image',
        'is_available',
    ];
}

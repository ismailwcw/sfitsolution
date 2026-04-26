<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'short_description',
        'long_description',
        'icon',
        'image',
        'price',
        'display_order',
        'status',
        'created_by',
        'updated_by'
    ];
}

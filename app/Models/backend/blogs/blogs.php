<?php

namespace App\Models\backend\blogs;

use Illuminate\Database\Eloquent\Model;

class blogs extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'email',
        'short_description',
        'long_description',
        'image',
        'video',
        'publish_date',
        'create_by',
        'update_by',
        'status'
    ];
}

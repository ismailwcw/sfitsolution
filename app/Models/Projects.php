<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'category',
        'short_description',
        'long_description',
        'thumbnail',
        'featured_image',
        'video_url',
        'client_name',
        'project_url',
        'technologies',
        'display_order',
        'status',
        'created_by',
        'updated_by'
    ];
}

<?php

namespace App\Models\backend\blogs;

use Illuminate\Database\Eloquent\Model;

class blogs extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'email',
        'short_description',
        'long_description',
        'image',
        'video',
        'publish_date',
        'create_by',
        'update_by',
        'created_by_id',
        'updated_by_id',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by_id', 'id');
    }

    public function getFormattedPublishDateAttribute()
    {
        return $this->publish_date ? \Carbon\Carbon::parse($this->publish_date)->format('M d, Y') : null;
    }
}

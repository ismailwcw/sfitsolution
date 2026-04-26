<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    public function blogs()
    {
        return $this->hasMany(\App\Models\backend\blogs\Blogs::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Request;

class PageSetting extends Model
{
    //
    protected $fillable = [
        'title',
        'email',
        'phone_number',
        'logo',
        'favicon',
        'facebook_link',
        'instagram_link',
        'linkedin_link',
        'x_link',
        'youtube_link',
        'github_link',
        'dribbble_link',
        'behance_link',
        'about_title',
        'about_description',
        'about_image',
        'contact_title',
        'contact_description',
        'services_title',
        'services_description',
        'blog_title',
        'blog_description'
    ];
}




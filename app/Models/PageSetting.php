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
        'x_link'];
}




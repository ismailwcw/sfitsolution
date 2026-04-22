<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'blood_group',
        'dob',
        'memberid',
        'photo',
        'cv',
        'address',
        'phone',
        'email',
        'status',
        'created_by',
        'updated_by'
    ];
}

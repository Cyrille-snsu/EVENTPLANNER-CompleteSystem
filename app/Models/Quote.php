<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_title',
        'package_summary',
        'preferred_date',
        'first_name',
        'last_name',
        'phone',
        'email',
        'special_request',
    ];
}

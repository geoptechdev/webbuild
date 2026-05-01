<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Socialsetting extends Model
{
    protected $fillable = [
        'user_id', 'facebook', 'twitter', 'gplus', 'linkedin', 'dribble', 'instagram',
        'f_status', 't_status', 'g_status', 'l_status', 'd_status', 'i_status'
    ];

    public $timestamps = false;
}

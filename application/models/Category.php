<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['photo', 'name', 'description', 'status'];
    public $timestamps = false;

    public function users() {
      return $this->hasMany('App\Models\User');
    }
}

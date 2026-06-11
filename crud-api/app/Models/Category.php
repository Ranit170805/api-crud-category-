<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //allows thes files to accept data input through our api
    protected $fillable = ['name', 'description', 'is_active'];
}

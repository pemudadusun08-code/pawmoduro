<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['owner', 'title', 'est', 'done'];

    protected $casts = ['done' => 'boolean', 'est' => 'integer'];
}

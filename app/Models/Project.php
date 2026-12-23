<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // These columns can be filled from the form
    protected $fillable = [
        'title',
        'description',
        'category',
        'project_url',
    ];
}

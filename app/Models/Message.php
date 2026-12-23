<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    // Columns a visitor can fill from the contact form
    protected $fillable = ['name', 'email', 'message'];

    // Treat is_read as true/false
    protected $casts = ['is_read' => 'boolean'];
}

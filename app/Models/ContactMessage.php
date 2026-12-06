<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'mobile', 'subject', 'body', 'email'];

    protected $casts = ['read_at' => 'datetime'];
}

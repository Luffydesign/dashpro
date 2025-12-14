<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Table name (optional if table name is 'messages')
    protected $table = 'messages';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'subject',
        'body',
        'created_at',
        'updated_at',
    ];

    // Hidden fields (optional)
    protected $hidden = [];

    // Cast fields (optional)
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

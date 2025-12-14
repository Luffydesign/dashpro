<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    // The table name (optional if table name is 'sales')
    protected $table = 'sales';

    // Mass assignable fields (optional)
    protected $fillable = [
        'amount',
        'user_id',
        'product_id',
        'created_at',
        'updated_at',
    ];

    // Hidden fields (optional)
    protected $hidden = [];

    // Cast fields (optional)
    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

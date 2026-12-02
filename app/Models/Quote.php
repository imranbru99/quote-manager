<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $table = 'quotes';

    protected $fillable = ['number', 'client', 'amount', 'accepted'];

    protected $casts = ['amount' => 'decimal:2', 'accepted' => 'boolean'];
}

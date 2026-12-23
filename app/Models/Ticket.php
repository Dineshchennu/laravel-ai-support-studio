<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'body',
        'status',
        'category',
        'priority',
        'sentiment',
        'summary',
    ];
}

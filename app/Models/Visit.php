<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address',
        'url',
        'user_agent',
        'device',
        'browser',
        'session_id',
        'visit_date',
        'country',
        'city'
    ];
}
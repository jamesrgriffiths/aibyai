<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'path', 'ip', 'user_agent', 'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}

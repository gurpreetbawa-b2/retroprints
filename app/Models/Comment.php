<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = [
        'archive_id', 'name', 'email', 'site', 'rating', 'poster_ip', 'comment','status'
    ];
    
}

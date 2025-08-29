<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class addShow extends Model
{
    use HasFactory;
    protected $fillable = [
        'showTitle', 'productionCo'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function archives()
    {
        return $this->hasMany(Archive::class, 'show');
    }
}

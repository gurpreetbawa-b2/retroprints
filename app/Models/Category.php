<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name','description'];
    // public function archives()
    // {
    //     return $this->hasMany(Archive::class , 'category');
    // }
    public function archives()
    {
        return $this->belongsToMany(Archive::class, 'archive_category');
    }
    protected static function booted()
{
    static::deleting(function ($category) {
        if ($category->archives()->exists()) {
            throw new \Exception("Cannot delete category because it is assigned to archives.");
        }
    });
}
}

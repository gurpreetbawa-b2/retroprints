<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SampleImage extends Model
{
    use HasFactory;
    protected $table = 'sample_images';

    protected $fillable = [
        'archive_id',
        'filename',
        'thumbnail',
        'title',
        'desc',
        'impressions',
        'date_added',
    ];

    // Optional: Define relationship
    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }
}

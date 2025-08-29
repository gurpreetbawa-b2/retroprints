<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'coverImage','sampleImage', 'category', 'publisher',
        'year', 'status', 'pages', 'written_by', 'drawn_by',
        'country', 'product_code', 'amazon_link', 'ebay_link',
        'etsy_link', 'mandarake_link','opt1','opt2','opt3','state',
        'owned','replace_pages','date','footer','show'
    ];
    // public function category()
    // {
    //     return $this->belongsTo(Category::class, 'category');
    // }
    

    // public function categoryObj()
    // {
    //     return $this->belongsTo(Category::class, 'category');
    // }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'archive_category');
    }

    public function statusObj()
    {
        return $this->belongsTo(ArchiveStatus::class, 'status');
    }

    public function getStatusNameAttribute(): string
    {
        if ($this->relationLoaded('statusObj') && $this->statusObj) {
            return (string) $this->statusObj->name;
        }
        if (is_numeric($this->status)) {
            $status = ArchiveStatus::find($this->status);
            return $status?->name ?? '';
        }
        return (string) ($this->status ?? '');
    }

    public function showObj()
    {
        return $this->belongsTo(addShow::class, 'show', 'id');
    }

    public function sampleImages()
    {
        return $this->hasMany(SampleImage::class);
    }

    protected static function booted()
    {
        static::deleting(function ($archive) {
            if ($archive->categories()->exists()) {
                throw new \Exception("Cannot delete archive because it has categories assigned.");
            }
        });
    }

}

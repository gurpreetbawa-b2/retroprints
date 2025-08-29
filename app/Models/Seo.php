<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    use HasFactory;
    protected $fillable = [
        'adsense_code',
        'facebook_url',
        'twitter_url',
        'pinterest_url',
        'admin_email',
        'welcome_text',
        'comment_setting',
        'send_approve_email',
        'recent_shows',
        'recent_comments',
        'total_sample_images',
        'cover_per_row',
        'site_name',
        'site_slogan',
        'site_footer',
        'title_format',
        'custom_title',
        'title_separator',
        'meta_description',
        'meta_keywords',
        'meta_author',
        'meta_copyright',
        'default_cover_image',
        'advert_image_url',
    ];

}

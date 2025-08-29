<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Seo; 

class SeoSocialMediaSeed extends Seeder
{
    
    public function run(): void
    {
        Seo::create([
            'adsense_code' => '<div style="width: 300px; height: 250px; background-color: #f1f1f1; color: #888; 
            display: flex; align-items: center; justify-content: center; 
            border: 1px dashed #ccc; font-family: Arial, sans-serif;">
  Adsense (300x250)
</div>',
            'facebook_url' => 'https://www.facebook.com/',
            'twitter_url' => 'https://www.twitter.com/',
            'pinterest_url'=> 'https://www.pinterest.com/',
        ]);
    }
    
}

<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\Archive;
use App\Models\Category;
use App\Models\SampleImage;
use App\Models\addShow;   

class SidebarComposer
{
    public function compose(View $view)
    {
        $seos = DB::table('seos')->get();
        $archives = Archive::all();
        $category = Category::all();
        $archiveRandamData = Archive::select('title', 'created_at', 'id', 'coverImage')->inRandomOrder()->first(); 
        $archivesSid = Archive::select('title', 'created_at', 'id')->latest()->take(10)->get(); 
        $showsSid = addShow::select('showTitle', 'id')->latest()->take(10)->get(); 
        $totalImages = 0;
        $allFilteredImages = [];
        $totalSampleImages = SampleImage::count() ; 
        $totalOwnedBooks = 0 ;
        $totalPublishedBooks = \App\Models\Archive::whereNotNull('state')
        ->where('state', '=', '1')
        ->count();
        $downloadablesBook = \App\Models\Archive::whereNotNull('footer')
    ->where('footer', '!=', '')
    ->count();
        foreach ($archives as $archive) {
            $images = json_decode($archive->coverImage, true);
            // $sampleImages = json_decode($archive->sampleImage, true);
            if($archive->owned){
                $totalOwnedBooks++ ;
            }
            if (is_array($images)) {
                $filtered = array_filter($images, function ($image) {
                    return preg_match('/\.(jpg|jpeg|png|gif|svg)$/i', $image);
                });

                $totalImages += count($filtered);

                foreach ($filtered as $image) {
                    $allFilteredImages[] = (object)[
                        'title' => $archive->title,
                        'id' => $archive->id,
                        'single_image' => $image
                    ];
                }
            }
            // if (is_array($sampleImages)) {
            //     $sampleFiltered = array_filter($sampleImages, function ($image) {
            //         return preg_match('/\.(jpg|jpeg|png|gif|svg)$/i', $image);
            //     });
            //     $totalSampleImages += count($sampleFiltered);
            // }
        }

        
        $archiveImage = count($allFilteredImages) > 0
            ? $allFilteredImages[array_rand($allFilteredImages)]
            : null;

        $view->with([
            'seos' => $seos,
            'archives' => $archives,
            'category' => $category,
            'archiveRandamData' => $archiveRandamData,
            'archivesSid' => $archivesSid,
            'archiveImage' => $archiveImage,
            'totalImages' => $totalImages,
            'totalOwnedBooks' => $totalOwnedBooks,
            'totalSampleImages' => $totalSampleImages,
            'downloadablesBook' => $downloadablesBook,
            'totalPublishedBooks' => $totalPublishedBooks,
            'showsSid'=>$showsSid
        ]);
    }
}

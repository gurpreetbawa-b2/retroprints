<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\Comment;
use App\Models\Category; 
use App\Models\Archive; 
use App\Models\addShow;   
use Illuminate\Support\Str;
use App\Models\SampleImage;
use App\Models\Seo; 

class FrontendController extends Controller
{   
    public function index()
    { 
        $setting = Seo::first();
        $comments_count = $setting->recent_comments?$setting->recent_comments:10 ; 
        $shows_count = $setting->recent_shows ? $setting->recent_shows : 10 ;
     $category = DB::table('categories')
    ->leftJoin('archives', 'categories.id', '=', 'archives.category')
    ->select(
        'categories.id', 
        'categories.name', 
        DB::raw('COUNT(archives.id) as archive_count')
    )
    ->groupBy('categories.id', 'categories.name')
    ->orderBy('categories.created_at', 'desc')
    ->limit(10)
    ->get();

    $archives = Archive::select('title', 'created_at','id')->latest()->take(10)->get();
    //$category = Category::latest()->take(10)->get();
    $comments = Comment::latest()->take($comments_count)->get();
    $shows = addShow::latest()->take($shows_count)->get();
   // $archivesShow = Archive::select('title', 'created_at','id','show')->latest()->take(10)->get();
    $archivesShow = DB::table('archives')
    ->join('add_shows', 'archives.show', '=', 'add_shows.id')
    ->whereNotNull('archives.show')
    ->orderBy('archives.id', 'desc') 
    ->limit(10)
    ->select('archives.*', 'add_shows.showTitle')
    ->get();
        
    return view('frontEnd.index', compact('archives','category','comments','archivesShow', 'shows')); 
    }
    

public function categoryArchives($id)
{  
    $category = Category::findOrFail($id); 
    $archives = Archive::where('category', $id)
        ->select('title', 'created_at','id','description')
        ->get();  

    return view('frontEnd.allCategoryData', compact('archives','category'));
}


public function detailPage($id)
{
    $archive = Archive::with('showObj')->find($id);
    // $archive = DB::table('archives')->where('id', $id)->first();  
    $seos = DB::table('seos')->get();  
    if (!$archive) {
        abort(404); 
    } 
    $archives = Archive::select('title')->get(); 
    // $archive->images = json_decode($archive->image);
    $archive->images = json_decode($archive->coverImage);   
    $comments = DB::table('comments')
        ->where('archive_id', $id)
        ->where('status', 1)
        ->orderBy('created_at', 'desc')
        ->get(); 
        $sampleImages = SampleImage::where('archive_id', $id)->get();

    return view('frontEnd.archiveDetailPage', compact('archive', 'sampleImages', 'comments','seos','archives'));
}


public function addComments(Request $request)
{
    $request->validate([
        'archive_id' => 'required|exists:archives,id',
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|max:255',
        'site'       => 'nullable|url|max:255',
        'rating'     => 'required|integer|min:1|max:5', 
        'comment'    => ['required', 'string', function ($attribute, $value, $fail) {
            if (str_word_count($value) > 1000) {
                $fail('The comment must not exceed 1000 words.');
            }
        }],
        //'g-recaptcha-response' => 'required|captcha',
        
    ]); 
    
    $setting = Seo::first();
    $comment_status = 0;
    if($setting->comment_setting == 'approved'){
        $comment_status = 1;
    }
    
    // Create the comment
    $comment = Comment::create([
        'archive_id' => $request->archive_id,
        'name' => $request->name,
        'email' => $request->email,
        'site' => $request->site,
        'rating' => $request->rating,
        'poster_ip' => $request->ip(),
        'comment' => $request->comment,
        'status' => $comment_status,
    ]);
    
    // Check if email notification is enabled and send email to admin
    if ($setting && $setting->send_approve_email === 'yes' && $setting->admin_email) {
        try {
            $archive = Archive::find($request->archive_id);
            if ($archive) {
                Mail::to($setting->admin_email)->send(new \App\Mail\CommentNotification($comment, $archive));
            }
        } catch (\Exception $e) {
            // Log the error but don't break the comment submission
            Log::error('Failed to send comment notification email: ' . $e->getMessage());
        }
    }
    
    return redirect()->route('archive.detailPage', ['id' => $request->archive_id])
    ->with('success', 'Comment submitted successfully!');
} 


public function frontEndSearch(Request $request)
{
    $searchName = $request->input('searchName'); 
    $archiveResults =  collect();
    $categoryResults = collect();
    $commentResults =  collect(); 
    if (!empty($searchName)) {
        $archiveResults = Archive::where(function($q) use ($searchName) {
            $q->where('title', 'like', '%' . $searchName . '%')
              ->orWhere('description', 'like', '%' . $searchName . '%')
              ->orWhere('publisher', 'like', '%' . $searchName . '%')
              ->orWhere('year', 'like', '%' . $searchName . '%')
              ->orWhere('pages', 'like', '%' . $searchName . '%')
              ->orWhere('written_by', 'like', '%' . $searchName . '%')
              ->orWhere('drawn_by', 'like', '%' . $searchName . '%')
              ->orWhere('country', 'like', '%' . $searchName . '%')
              ->orWhere('product_code', 'like', '%' . $searchName . '%')
              ->orWhereHas('categories', function($cq) use ($searchName){
                  $cq->where('name', 'like', '%' . $searchName . '%');
              })
              ->orWhereHas('statusObj', function($sq) use ($searchName){
                  $sq->where('name', 'like', '%' . $searchName . '%');
              });
        })->get();  
        $categoryResults = Category::where('name', 'like', '%' . $searchName . '%')->get();  
        $commentResults = Comment::where('name', 'like', '%' . $searchName . '%')->get(); 
    } 
    return view('frontEnd.search', compact('archiveResults', 'categoryResults', 'commentResults'));
}  

public function getAllImages($id)
{
    
    $archive = Archive::findOrFail($id);
    $archive->images = json_decode($archive->image);
    $archives = Archive::select('title', 'description','id')->get(); 
    
    return view('frontEnd.GetImages', compact('archive','archives'));
} 

public function archiveList(Request $request)
{
    $query = \App\Models\Archive::query();
    if ($request->filled('searchName')) {
        $searchName = $request->input('searchName');
        $query->where(function($q) use ($searchName) {
            $q->where('title', 'like', "%{$searchName}%")
              ->orWhere('description', 'like', "%{$searchName}%")
              ->orWhere('publisher', 'like', "%{$searchName}%")
              ->orWhere('year', 'like', "%{$searchName}%")
              ->orWhere('pages', 'like', "%{$searchName}%")
              ->orWhere('written_by', 'like', "%{$searchName}%")
              ->orWhere('drawn_by', 'like', "%{$searchName}%")
              ->orWhere('country', 'like', "%{$searchName}%")
              ->orWhere('product_code', 'like', "%{$searchName}%")
              ->orWhereHas('categories', function($cq) use ($searchName){
                  $cq->where('name', 'like', "%{$searchName}%");
              })
              ->orWhereHas('statusObj', function($sq) use ($searchName){
                  $sq->where('name', 'like', "%{$searchName}%");
              });
        });
    }
    if ($request->filled('year')) $query->where('year', $request->year);
    if ($request->filled('country')) $query->where('country', $request->country);
    $selectedCategory = null;
    if ($request->filled('category')){
        $query->whereHas('categories', function($cq) use ($request){ $cq->where('categories.id', $request->category); });
        $selectedCategory = \App\Models\Category::find($request->category);

    } 
    if ($request->filled('show')) $query->where('show', $request->show);
    if ($request->filled('sort')) {
        if ($request->sort === 'title_asc') {
            $query->orderBy('title', 'asc');
        } elseif ($request->sort === 'title_desc') {
            $query->orderBy('title', 'desc');
        }
    } else {
        $query->orderBy('created_at', 'desc')->orderBy('show', 'asc')
        ->orderBy('year', 'asc')
        ->orderBy('title', 'asc');
    }
    $years = Archive::select('year')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year')
            ->filter()
            ->values();

    $countries = Archive::select('country')
            ->distinct()
            ->orderBy('country', 'asc')
            ->pluck('country')
            ->filter()
            ->values();
    // Use simple pagination to avoid heavy COUNT(*) on very large tables
    $perPage = (int) ($request->input('per_page', 24));
    $perPage = $perPage > 0 && $perPage <= 96 ? $perPage : 24;
    $archives = $query->with(['categories'])->paginate($perPage)->appends($request->all());
    $categories = \App\Models\Category::orderBy('name', 'asc')->get();
    $shows = \App\Models\addShow::orderBy('showTitle', 'asc')->get();
    $seo = Seo::first('cover_per_row');
    return view('frontEnd.archiveList', compact('archives', 'categories', 'shows', 'years', 'countries', 'seo', 'selectedCategory'));
}

public function ownedBookList(Request $request)
{
    $query = \App\Models\Archive::query();
    $query->has('sampleImages');;
    if ($request->filled('searchName')) {
        $searchName = $request->input('searchName');
        $query->where(function($q) use ($searchName) {
            $q->where('title', 'like', "%{$searchName}%")
              ->orWhere('description', 'like', "%{$searchName}%")
              ->orWhere('publisher', 'like', "%{$searchName}%")
              ->orWhere('year', 'like', "%{$searchName}%")
              ->orWhere('status', 'like', "%{$searchName}%")
              ->orWhere('pages', 'like', "%{$searchName}%")
              ->orWhere('written_by', 'like', "%{$searchName}%")
              ->orWhere('drawn_by', 'like', "%{$searchName}%")
              ->orWhere('country', 'like', "%{$searchName}%")
              ->orWhere('product_code', 'like', "%{$searchName}%");
        });
    }
    if ($request->filled('year')) $query->where('year', $request->year);
    if ($request->filled('country')) $query->where('country', $request->country);
    $selectedCategory = null;
    if ($request->filled('category')){
        $query->whereHas('categories', function($cq) use ($request){ $cq->where('categories.id', $request->category); });
        $selectedCategory = \App\Models\Category::find($request->category);

    } 
    if ($request->filled('show')) $query->where('show', $request->show);
    if ($request->filled('sort')) {
        if ($request->sort === 'title_asc') {
            $query->orderBy('title', 'asc');
        } elseif ($request->sort === 'title_desc') {
            $query->orderBy('title', 'desc');
        }
    } else {
        $query->orderBy('created_at', 'desc')->orderBy('show', 'asc')
        ->orderBy('year', 'asc')
        ->orderBy('title', 'asc');
        
    }
    $archives = $query->with(['categories'])->paginate(12)->appends($request->all());
    
    $categories = \App\Models\Category::orderBy('name', 'asc')->get();
    $shows = \App\Models\addShow::orderBy('showTitle', 'asc')->get();
    $years = Archive::select('year')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year')
            ->filter()
            ->values();

$countries = Archive::select('country')
            ->distinct()
            ->orderBy('country', 'asc')
            ->pluck('country')
            ->filter()
            ->values();
    return view('frontEnd.archiveList', compact('archives', 'categories', 'shows', 'years', 'countries' , 'selectedCategory'));
}

public function showSampleImage($archiveId,$title, $image)
{
    $archive = \App\Models\Archive::findOrFail($archiveId);
    DB::table('sample_images')
    ->where('archive_id', $archiveId)
    ->where('filename', $image)
    ->increment('impressions');
    $imagePath = storage_path('app/public/images/' . $image);
    $dimensions = @getimagesize($imagePath);
    $size = file_exists($imagePath) ? filesize($imagePath) : 0;
    $format = pathinfo($imagePath, PATHINFO_EXTENSION);
    $date = $archive->date ?? $archive->year ?? $archive->created_at;
    return view('frontEnd.sampleImageDetail', [
        'archive' => $archive,
        'title' => $title,
        'image' => $image,
        'dimensions' => $dimensions,
        'size' => $size,
        'format' => $format,
        'date' => $date,
    ]);
}

public function showAboutUs(){
    return view('frontEnd.aboutUs');
}
public function showContactUs(){
    return view('frontEnd.contactUs');
}
public function showSupportUs(){
    return view('frontEnd.supportUs');
}

public function showNewSample(){
    $ids = DB::table('sample_images')
    ->distinct()
    ->pluck('archive_id');

$extra['newestArchives'] = Archive::whereIn('id', $ids)
    ->where('created_at', '>=', now()->subDays(60))
    ->orderBy('created_at', 'desc')
    ->orderBy('show', 'asc')
    ->orderBy('year', 'asc')
    ->orderBy('title', 'asc')
    ->paginate((int) request('per_page', 24))
    ->appends(request()->all());
    
    return view('frontEnd.NewSample', $extra);
}

public function booksWithPages(){
    $ids = DB::table('sample_images')
    ->distinct()
    ->pluck('archive_id');

$extra['newestArchives'] = Archive::whereIn('id', $ids)
    ->orderBy('created_at', 'desc')
    ->orderBy('show', 'asc')
    ->orderBy('year', 'asc')
    ->orderBy('title', 'asc')
    ->paginate((int) request('per_page', 24))
    ->appends(request()->all());
    return view('frontEnd.BooksWithPages', $extra);
}

public function BooksOwned(){
    $extra['newestArchives'] = Archive::where('owned', 1)
        ->orderBy('created_at', 'desc')->orderBy('show', 'asc')
        ->orderBy('year', 'asc')
        ->orderBy('title', 'asc')
        ->paginate((int) request('per_page', 24))->appends(request()->all());
        return view('frontEnd.BooksOwned', $extra);
}

public function downloadBooks(){
    $per = (int) request('per_page',  24);
        if (!in_array($per, [24, 40, 60, 80], true)) { $per =  24; }
        $extra['newestArchives'] = Archive::whereNotNull('footer')
        ->where('footer', '!=', '')
        ->orderBy('created_at', 'desc')->orderBy('show', 'asc')
        ->orderBy('year', 'asc')
        ->orderBy('title', 'asc')
        ->paginate($per)->appends(request()->all());
        return view('frontEnd.downloadBooks', $extra);

}

public function completeEbooks(){
    $per = (int) request('per_page', 60);
        if (!in_array($per, [24, 40, 60, 80], true)) { $per = 60; }
        $extra['newestArchives'] = Archive::whereNotNull('footer')
        ->where('footer', '!=', '')
        ->orderBy('created_at', 'desc')->orderBy('show', 'asc')
        ->orderBy('year', 'asc')
        ->orderBy('title', 'asc')
        ->paginate($per)->appends(request()->all());
        return view('frontEnd.completeEBooks', $extra);

}

public function showStaticPage($pageName)
{
    $paypalImg = asset('assets/images/img-paypal.png');
    // Example static page data (replace with DB or config as needed)
    $pages = [
       
        'download-books' => [
            'title' => 'Donwloadable Books',
            'description' => <<<HTML
            
            HTML
        ],
        'complete-ebooks' => [
            'title' => '',
            'description' => <<<HTML
            
            HTML
        ],
        // Add more pages as needed
    ];
    $page = $pages[$pageName] ?? [
        'title' => 'Page Not Found',
        'description' => 'Sorry, the page you are looking for does not exist.'
    ];

    $extra = [];
    if ($pageName === 'newest-samples') {
        
    }elseif($pageName === 'books-with-pages') {
        
    }elseif($pageName === 'books-owned') {
        
    }elseif($pageName === 'download-books' || $pageName === 'complete-ebooks') {
        $per = (int) request('per_page', $pageName === 'complete-ebooks' ? 60 : 24);
        if (!in_array($per, [24, 40, 60, 80], true)) { $per = $pageName === 'complete-ebooks' ? 60 : 24; }
        $extra['newestArchives'] = Archive::whereNotNull('footer')
        ->where('footer', '!=', '')
        ->orderBy('created_at', 'desc')->orderBy('show', 'asc')
        ->orderBy('year', 'asc')
        ->orderBy('title', 'asc')
        ->paginate($per)->appends(request()->all());
    }

    return view('frontEnd.staticPage', array_merge([
        'title' => $page['title'],
        'description' => $page['description'],
    ], $extra));
}

public function printImage($archiveId, $image)
{
    $archive = \App\Models\Archive::findOrFail($archiveId);
    return view('frontEnd.printImage', [
        'archive' => $archive,
        'image' => $image,
    ]);
}

public function showArchivesByShow($showId)
{
    $show = \App\Models\addShow::findOrFail($showId);
    $archives = \App\Models\Archive::where('show', $showId)->with('sampleImages')
        ->orderBy('year', 'asc')
        ->get();
    $categories = \App\Models\Category::orderBy('name', 'asc')->get();
    $shows = \App\Models\addShow::orderBy('showTitle', 'asc')->get();

    return view('frontEnd.archivesByShow', compact('archives', 'categories', 'shows', 'show'));
}

    /**
     * Return 10 random archives for the eBay widget (id, title, coverImage)
     */
    public function randomArchivesWidget()
    {
        $archives = \App\Models\Archive::select('id', 'title', 'coverImage' , 'ebay_link')
            ->inRandomOrder()
            ->take(10)
            ->get();
        // Decode coverImage JSON for each archive
        $archives->transform(function ($archive) {
            $images = json_decode($archive->coverImage, true);
            $archive->coverImage = is_array($images) && count($images) > 0 ? $images[0] : null;
            return $archive;
        });
        return response()->json($archives);
    }
}

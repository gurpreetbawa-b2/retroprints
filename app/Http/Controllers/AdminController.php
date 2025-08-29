<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator; 
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Models\Archive;
use App\Models\Comment;
use App\Models\Seo; 
use App\Models\addShow;  
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\SampleImage;
use App\Models\ArchiveStatus;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{ 
    public function index()
    {
        return view('auth.vendor.login');
    } 
    public function login(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required',
    ]); 
    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    } 
    $credentials = $request->only('email', 'password'); 
    if (Auth::guard('admin')->attempt($credentials)) {
        return redirect()->route('listing.getAllShow');
    } 
    return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
   }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.index');
    }

    public function  dashboard(){ 
        
        return view ('admin.dashboardAdmin');
    }
    public function setAllStatus(Request $request)
    {
        $query = Archive::query();
    
        // Apply searchName filter (title/category)
        if ($request->filled('searchName')) {
            $searchName = $request->input('searchName');
            $query->where(function($q) use ($searchName) {
                $q->where('title', 'like', '%' . $searchName . '%');

                // Search in related categories
                $q->orWhereHas('categories', function($catQuery) use ($searchName) {
                    $catQuery->where('name', 'like', '%' . $searchName . '%');
                });
            });
        }
    
        // Apply showId filter
        if ($request->filled('showId')) {
            $query->where('show', $request->input('showId'));
        }
    
        // Get the status from the form data (button value)
        $status = $request->input('status');
        if (!$status) {
            return redirect()->back()->withErrors(['error' => 'Status is required.']);
        }
    
        // Update filtered rows only
        $updatedCount = $query->update(['status' => $status]);
    
        // Redirect back with success message and keep filters
        return redirect()->back()->with('success', "$updatedCount records updated to '$status' status successfully.");
    }
    

    public function getAllArchives(Request $request)
    {
        $query = Archive::query(); 
        if ($request->has('searchName') && !empty($request->searchName)) {
            $searchName = $request->searchName;
            $query->where(function($q) use ($searchName) {
                $q->where('title', 'like', '%' . $searchName . '%')
                  // search by category name via relation
                  ->orWhereHas('categories', function($cq) use ($searchName) {
                      $cq->where('name', 'like', '%' . $searchName . '%');
                  });
            });
        }
        $show = false;
        if($request->has('showId') && !empty($request->showId)){
            $showId = $request->showId;
            $query->where(function($q) use ($showId) {
                $q->where('show', '=',  $showId );
            });
            $show = addShow::find($showId);
        }
        $totalRecords = (clone $query)->count();
        $totalOwnedRecords = (clone $query)->where('owned' , 1)->count();
        $archiveData = $query->with(['sampleImages','categories'])->orderBy('title', 'asc')->paginate(25); 
        $allStatus = ArchiveStatus::all();
        $archiveData->appends($request->all()); 
        return view('admin.archivesListing', compact('archiveData' , 'show', 'totalRecords', 'totalOwnedRecords', 'allStatus'));
    }
    
    
    public function getAllCategory(Request $request)
    {
        $query = Category::query(); 
        if ($request->has('searchName') && !empty($request->searchName)) {
            $searchName = $request->searchName;
            $query->where(function($q) use ($searchName) {
                
                $q->WhereHas('categories', function($catQuery) use ($searchName) {
                    $catQuery->where('name', 'like', '%' . $searchName . '%');
                });
                  
            });
        } 
        $categories = $query->paginate(10); 
        $categories->appends($request->all()); 
        return view('admin.categoryListing', compact('categories'));
    }

public function addCategory(Request $request){ 
    $request->validate([
        'categoryName' => 'required|string|max:255',
    ]); 
    Category::create([
        'name' => $request->categoryName,
        'description' => $request->categoryDescription,
    ]); 
    return redirect()->route('listing.getAllCategory')->with('success', 'category added successfully!');  
}


public function editCategory($id, Request $request) 
{
    $category = Category::findOrFail($id); 
    return view('admin.editCategory', compact('category'));  
}

public function updateCategory(Request $request, $id)
{ 
    $category = Category::findOrFail($id); 
    $validated = $request->validate([
        'name' => 'required|max:255',
        'description' => 'required',
       
    ]);  
    $category->update($validated);  
    return redirect()->route('listing.getAllCategory')->with('success', 'Data Updated Successfully!');
}

public function destroyCategory($id)
{
    $category = Category::findOrFail($id);
    if ($category->archives()->exists()) {
        return redirect()->route('listing.getAllCategory')->withErrors(['error' => 'Cannot delete category: it is linked to one or more books.']);
    }
    $category->delete(); 
    return redirect()->route('listing.getAllCategory')->with('success', 'category deleted successfully!');
}


public function viewCateoryForm(){

    return view('admin.category');
}

public function viewArchives(Request $request)
{
    $categories  = Category::all();
    $show  = addShow::all();
    $selectedShow = 0;
    if ($request->has('showId') && !empty($request->showId)) {
        $selectedShow = $request->showId;
    }
    return view('admin.addArchives', compact('categories','show', 'selectedShow'));
} 
public function addArchives(Request $request)
{
  $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'nullable',
        'coverImage.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        'sampleImage.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  
        'category' => 'required',
        'show' => 'required',
        'publisher' => 'nullable|max:255',
        'year' => 'nullable|integer|max:' . now()->year,
        'status' => 'required|max:255',
        'pages' => 'nullable|integer|min:1',
        'written_by' => 'nullable|max:255',
        'drawn_by' => 'nullable|max:255',
        'country' => 'required|max:255',
        'product_code' => 'nullable|max:255',
        'amazon_link' => 'nullable|url',
        'ebay_link' => 'nullable|url',
        'etsy_link' => 'nullable|url',
        'mandarake_link' => 'nullable|url',
        'opt1' => 'nullable|max:255',
        'opt2' => 'nullable|max:255',
        'opt3' => 'nullable|max:255',
        'state' => 'required|max:255', 
        'date' => 'required|date',
        'footer' => 'nullable|string',
    ]); 
    Log::info('Archive validation passed.', ['validated_data' => $validated]); 
  
    $validated['owned'] = $request->input('owned') === 'on' ? 1 : 0;
    $validated['replace_pages'] = $request->input('replace_pages') === 'on' ? 1 : 0;

    // Do NOT persist legacy category field on archives table anymore
    // Parse selected category IDs from hidden input (CSV)
    $rawCategories = $request->input('category');
    $categoryIds = collect(is_array($rawCategories) ? $rawCategories : explode(',', (string) $rawCategories))
        ->filter(fn($id) => $id !== null && $id !== '')
        ->map(fn($id) => (int) $id)
        ->unique()
        ->values()
        ->all();

    $imageFilenames = []; 
    
    if ($request->hasFile('coverImage') && is_array($request->file('coverImage'))) {
        foreach ($request->file('coverImage') as $image) {
            $path = $image->store('public/images');
            $imageFilenames[] = basename($path);
        } 
        $validated['coverImage'] = !empty($imageFilenames) ? json_encode($imageFilenames) : null;
        Log::info('Uploaded multiple images.', ['images' => $imageFilenames]);
    } else {
        $validated['coverImage'] = null;
        Log::info('No images uploaded.');
    } 

    $imageSampleName = []; 
    if ($request->hasFile('sampleImage') && is_array($request->file('sampleImage'))) {
        foreach ($request->file('sampleImage') as $image) {
            $path = $image->store('public/images');
            $imageSampleName[] = basename($path);
        } 
        $validated['sampleImage'] = !empty($imageSampleName) ? json_encode($imageSampleName) : null;
        Log::info('Uploaded multiple sample images.', ['images' => $imageSampleName]);
    } else {
        $validated['sampleImage'] = null;
        Log::info('No images uploaded.');
    } 

    try {
        // Remove legacy 'category' before create (avoid mass-assign)
        unset($validated['category']);
        $archive = Archive::create($validated); 
        // Sync pivot categories
        if (!empty($categoryIds)) {
            $archive->categories()->sync($categoryIds);
        }
        Log::info('New archive created.', [
            'archive_id' => $archive->id,
            'user_id' => auth()->id() ?? 'guest',
            'title' => $validated['title']
        ]); 
        return redirect()->route('listing.getAllArchives')->with('success', 'Data Added Successfully!');
    } catch (\Exception $e) {
        Log::error('Failed to create archive', [
            'error' => $e->getMessage(),
            'validated_data' => $validated
        ]);
        return redirect()->back()->withInput()->withErrors(['archive_error' => 'Failed to save archive: ' . $e->getMessage()]);
    }
}

    public function show($id)
    {
        $categories = Category::all();
        $archive = Archive::findOrFail($id);
        $show  = addShow::all(); 
        return view('admin.show', compact('archive','categories','show' ));
    }
    public function edit($id, Request $request) 
    {
        $categories = Category::all(); 
        $archive = Archive::with('categories')->findOrFail($id); 
        $show  = addShow::all();
        return view('admin.edit', compact('archive','categories' , 'show'));  
    }

    
    public function updateArchives(Request $request, $id)
    {
        $archive = Archive::findOrFail($id);
    
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'coverImage.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sampleImage.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required',
            'show' => 'required',
            'publisher' => 'nullable|max:255',
            'year' => 'nullable|integer|max:' . now()->year,
            'status' => 'required|max:255',
            'pages' => 'nullable|integer|min:1',
            'written_by' => 'nullable|max:255',
            'drawn_by' => 'nullable|max:255',
            'country' => 'required|max:255',
            'product_code' => 'nullable|max:255',
            'amazon_link' => 'nullable|url',
            'ebay_link' => 'nullable|url',
            'etsy_link' => 'nullable|url',
            'mandarake_link' => 'nullable|url',
            'opt1' => 'nullable|max:255',
            'opt2' => 'nullable|max:255',
            'opt3' => 'nullable|max:255',
            'state' => 'required|max:255',
            'date' => 'required|date',
            'footer' => 'nullable|string',
            'previous_image_type' => 'nullable|string',
            'imageType' => 'nullable|string',
            'deleted_images' => 'nullable|array',
        ]);

    
        $validated['owned'] = $request->input('owned') === 'on' ? 1 : 0;
        $validated['replace_pages'] = $request->input('replace_pages') === 'on' ? 1 : 0;
    
        // Parse selected category IDs from hidden input (CSV)
        $rawCategories = $request->input('category');
        $categoryIds = collect(is_array($rawCategories) ? $rawCategories : explode(',', (string) $rawCategories))
            ->filter(fn($id) => $id !== null && $id !== '')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    
        // Do not persist legacy category field on archives
        unset($validated['category']);
    
        $imageType = $request->input('imageType');
        $previousType = $request->input('previous_image_type');
        $deletedImagesRaw = $request->input('deleted_images', []);
        $deletedImages = [];

        foreach ($deletedImagesRaw as $item) {
            if (is_string($item) && $decoded = json_decode($item, true)) {
                $deletedImages = array_merge($deletedImages, $decoded);
            } else {
                $deletedImages[] = $item; // fallback if plain string
            }
        }

        $coverKey = 'coverImage';
        $sampleKey = 'sampleImage';
    
        $originalCover = json_decode($archive->coverImage, true) ?? [];
        $originalSample = json_decode($archive->sampleImage, true) ?? [];
    
        if ($imageType && $imageType !== $previousType) {
            if ($imageType === 'cover' && !empty($originalSample)) {
                foreach ($originalSample as $img) {
                    Storage::delete("public/images/{$img}");
                }
                $validated[$sampleKey] = null;
            }
            if ($imageType === 'sample' && !empty($originalCover)) {
                foreach ($originalCover as $img) {
                    Storage::delete("public/images/{$img}");
                }
                $validated[$coverKey] = null;
            }
        }
    
        $originalCover = array_diff($originalCover, $deletedImages);
        $originalSample = array_diff($originalSample, $deletedImages);
    
        foreach ($deletedImages as $img) {
            Storage::delete("public/images/{$img}");
        }
    
        if ($request->hasFile($coverKey)) {
            $newImages = [];
            foreach ($request->file($coverKey) as $file) {
                $path = $file->store('public/images');
                $newImages[] = basename($path);
            }
            $validated[$coverKey] = json_encode(array_merge($originalCover, $newImages));
        } else {
            $validated[$coverKey] = $imageType === 'cover' ? json_encode(array_values($originalCover)) : null;
        }
    
        if ($request->hasFile($sampleKey)) {
            $newImages = [];
            foreach ($request->file($sampleKey) as $file) {
                $path = $file->store('public/images');
                $newImages[] = basename($path);
            }
            $validated[$sampleKey] = json_encode(array_merge($originalSample, $newImages));
        } else {
            $validated[$sampleKey] = $imageType === 'sample' ? json_encode(array_values($originalSample)) : null;
        }
    
        // Persist archive
        $archive->update($validated);
        // Sync pivot categories
        $archive->categories()->sync($categoryIds);
        
        return redirect()->route('listing.getAllArchives', ['showId' => $request->input('show')])->with('success', 'Data Updated Successfully!');
    }
    
    public function destroy($id)
    {
        $archive = Archive::findOrFail($id);
        if ($archive->sampleImages()->count() > 0 || \App\Models\Comment::where('archive_id', $archive->id)->count() > 0) {
            return redirect()->route('listing.getAllArchives')->withErrors(['error' => 'Cannot delete book: it has linked sample images or comments.']);
        }
        $archive->delete(); 
        Log::info('Archive deleted.', [
            'archive_id' => $archive->id,
            'user_id' => auth()->id() ?? 'guest'
        ]); 
        return redirect()->route('listing.getAllArchives')->with('success', 'Archive deleted successfully!');
    }
    
  
    public function comments(Request $request)
    {
        if ($request->has('status') && $request->has('comment_id')) {
            $comment = Comment::findOrFail($request->comment_id);
            $comment->status = $request->status;
            $comment->save(); 
            return redirect()->back()->with('success', 'Comment status updated successfully.');
        } 
        $query = Comment::query(); 
        if ($request->has('searchName') && !empty($request->searchName)) {
            $searchName = $request->searchName;
            $query->where(function($q) use ($searchName) {
                $q->where('name', 'like', '%' . $searchName . '%');
            });
        } 
        $commentData = $query->orderBy('created_at', 'desc')->paginate(25);
        $commentData->appends($request->all()); 
        return view('admin.commentListing', compact('commentData'));
    }

    public function destroyComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete(); 
        Log::info('comment deleted.', [
            'comment_id' => $comment->id,
        ]); 
        return redirect()->route('listing.comments')->with('success', 'Comment deleted successfully!');
    }

    public function showComment($id)
    {
        $comment = Comment::findOrFail($id); 
        return view('admin.showComment', compact('comment'));
    }

    public function updateComment(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'site' => 'nullable|url|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'status' => 'required|integer|in:0,1,2',
        ]);
        $comment->update($validated);
        return redirect()->route('listing.comments')->with('success', 'Comment updated successfully.');
    }

    // setting up for seo and social media


    public function showSEOSocialMedia()
    {
         $setting = Seo::first(); 
        return view('admin.showSeoSocialMedia', compact('setting'));
    }

    public function create()
    {
        $setting = Seo::first(); 
        return view('admin.seoSocialMedia', compact('setting'));
    }

    public function configurations()
    {
        $setting = Seo::first(); 
        return view('admin.configurations', compact('setting'));
    }

    public function updateConfigurations(Request $request, $id)
    {
        $setting = Seo::findOrFail($id); 
        $setting->update($request->only([
            'admin_email','welcome_text','comment_setting',  'send_approve_email','recent_shows', 'recent_comments','total_sample_images',  'cover_per_row','site_name','site_slogan',
            'site_footer','title_format','custom_title','title_separator','meta_description','meta_keywords','meta_author','meta_copyright','default_cover_image',
            'advert_image_url',
        ])); 
        return redirect()->route('settings.configurations')->with('success', 'Data has been updated successfully!');
    }
public function showConfigurations()
{
    $setting = Seo::first(); 
    return view('admin.showConfigurations', compact('setting'));
}

    public function store($id, Request $request)
    {
        $validated = $request->validate([
            'adsense_code'   => 'nullable|string',
            'facebook_url'   => 'nullable|url',
            'twitter_url'    => 'nullable|url',
            'pinterest_url'  => 'nullable|url',
        ]); 
        $seo = Seo::findOrFail($id); 
        $seo->update($request->only([
            'adsense_code', 'facebook_url', 'twitter_url', 'pinterest_url',
        ]));
    
        return redirect()->route('settings.create')
            ->with('success', 'Data has been updated successfully!');
    }
    
 

// Crud opeataio of show

    public function viewShowForm(){

        return view('admin.addShow');
    }
    
    public function getAllShow(Request $request)
    {
        $query = addShow::query(); 
        if ($request->has('searchName') && !empty($request->searchName)) {
            $searchName = $request->searchName;
            $query->where(function($q) use ($searchName) {
                $q->where('showTitle', 'like', '%' . $searchName . '%');
            });
        } 
        $query->orderBy('showTitle', 'asc');
        $totalRecords = (clone $query)->count();

        $showData = $query->paginate(25); 
        $showData->appends($request->all()); 
        // Add total_books and total_owned_books for each show
        foreach ($showData as $show) {
            $show->total_books = \App\Models\Archive::where('show', $show->id)->count();
            $show->total_owned_books = \App\Models\Archive::where('show', $show->id)->where('owned', 1)->count();
        }
        return view('admin.showListing', compact('showData', 'totalRecords'));
    }


    public function addShow(Request $request){ 
        
        $request->validate([
            'showTitle' => 'required|string|max:255',
            'productionCo' => 'required|string|max:255',
        ]); 
        addShow::create([
            'showTitle' => $request->showTitle,
            'productionCo' => $request->productionCo,
        ]); 
        return redirect()->route('listing.getAllShow')->with('success', 'show added successfully!'); 
    
    } 
    public function editShow($id, Request $request) 
    {
        $show = addShow::findOrFail($id); 
        return view('admin.editShow', compact('show'));  
    }

    public function updateShow(Request $request, $id)
    { 
        $show = addShow::findOrFail($id); 
        $validated = $request->validate([
            'showTitle' => 'required|max:255',
            'productionCo' => 'required',
        
        ]);  
        $show->update($validated);  
        return redirect()->route('listing.getAllShow')->with('success', 'Show Updated Successfully!');
    }

    public function destroyShow($id)
    {
        $show = addShow::findOrFail($id);
        if (\App\Models\Archive::where('show', $show->id)->count() > 0) {
            return redirect()->route('listing.getAllShow')->withErrors(['error' => 'Cannot delete show: it is linked to one or more books.']);
        }
        $show->delete(); 
        return redirect()->route('listing.getAllShow')->with('success', 'Show deleted successfully!');
    }

    public function setOwnedDate(Request $request)
    {
        $cutoff = Carbon::now()->subDays(1); // 14 days ago
        $resetDate = '2019-01-01 00:00:00';    // Desired fixed timestamp

        $affected = \App\Models\Archive::where('owned', 1)
            ->where('created_at', '<', $cutoff)
            ->update(['created_at' => $resetDate]);
        
        return redirect()->back()->with('success', "Owned book dates updated for $affected books.");
    }

    public function addImages($id){
        $archive = Archive::findOrFail($id);
        $show = $archive->show ? addShow::find($archive->show) : null;
        $sampleImages = SampleImage::where('archive_id', $id)->get();
        $total_sample_images = Seo::first('total_sample_images')->total_sample_images;
        return view('admin.sampleImages', compact('sampleImages', 'id', 'archive', 'show' , 'total_sample_images'));
    }

    public function updateSampleImages(Request $request, $archiveId)
{
    $folder = "public/images/book_{$archiveId}";
    $relativeFolder = "book_{$archiveId}";
    // Update existing images
    if ($request->has('images')) {
        foreach ($request->images as $imageData) {
            $image = SampleImage::find($imageData['id']);
            if (!$image) continue;

            $image->title = $imageData['title'] ?? '';
            $image->desc = $imageData['desc'] ?? '';
            $image->impressions = $imageData['impressions'] ?? 0;
            $image->date_added = $imageData['date_added'] ?? now();

            if ($request->hasFile("images.{$imageData['id']}.file")) {
                $file = $request->file("images.{$imageData['id']}.file");
                $filenameOnly = time().'_'.$file->getClientOriginalName();
                // store into per-archive folder
                $file->storeAs($folder, $filenameOnly);
                $newRelative = $relativeFolder . '/' . $filenameOnly;

                // Delete old file if exists
                if ($image->filename) {
                    \Illuminate\Support\Facades\Storage::delete('public/images/' . $image->filename);
                }

                $image->filename = $newRelative;
            }

            $image->save();
        }
    }

    // Add new images
    if ($request->hasFile('sampleImage')) {
        foreach ($request->file('sampleImage') as $index => $file) {
            $title = $request->sample_title[$index] ?? '';
            $desc = $request->sample_description[$index] ?? '';
            $impressions = $request->sample_impression[$index] ?? 0;
            $date = $request->sample_date[$index] ?? now();

            $filenameOnly = time().'_'.$file->getClientOriginalName();
            $file->storeAs($folder, $filenameOnly);
            $relativePath = $relativeFolder . '/' . $filenameOnly;

            SampleImage::create([
                'archive_id' => $archiveId,
                'title' => $title,
                'desc' => $desc,
                'impressions' => $impressions,
                'date_added' => $date,
                'filename' => $relativePath
            ]);
        }
    }

    return redirect()->route('listing.getAllArchives')->with('success', 'Sample images updated successfully.');
}

public function deleteSampleImage($id)
{
    $image = SampleImage::findOrFail($id);

    // Delete the file if exists
    if ($image->filename) {
        Storage::delete('public/images/' . $image->filename);
    }

    $image->delete();

    return redirect()->route('listing.getAllArchives')->with('success', 'Sample image deleted successfully.');
}

    public function thumbnailView(Request $request)
    {
        $query = Archive::query();
        
        // Apply searchName filter
        if ($request->filled('searchName')) {
            $searchName = $request->input('searchName');
            $query->where(function($q) use ($searchName) {
                $q->where('title', 'like', '%' . $searchName . '%')
                  ->orWhereHas('categories', function($cq) use ($searchName) {
                      $cq->where('name', 'like', '%' . $searchName . '%');
                  });
            });
        }
        
        // Apply showId filter
        $show = null;
        if ($request->filled('showId')) {
            $show = addShow::find($request->input('showId'));
            $query->where('show', $request->input('showId'));
        }
        
        // Sort DESC by Year, then by ID
        $query->orderBy('year', 'desc')->orderBy('id', 'desc');
        
        // Get all records without pagination for bulk editing
        $archives = $query->with('categories')->get();
        
        // Get total counts
        $totalRecords = $query->count();
        $totalOwnedRecords = (clone $query)->where('owned', 1)->count();
        
        return view('admin.thumbnailView', compact('archives', 'show', 'totalRecords', 'totalOwnedRecords'));
    }
    
    public function printView(Request $request)
    {
        $query = Archive::query();
        
        // Apply searchName filter
        if ($request->filled('searchName')) {
            $searchName = $request->input('searchName');
            $query->where(function($q) use ($searchName) {
                $q->where('title', 'like', '%' . $searchName . '%')
                  ->orWhereHas('categories', function($cq) use ($searchName) {
                      $cq->where('name', 'like', '%' . $searchName . '%');
                  });
            });
        }
        
        // Apply showId filter
        $show = null;
        if ($request->filled('showId')) {
            $show = addShow::find($request->input('showId'));
            $query->where('show', $request->input('showId'));
        }
        
        // Sort ASC by Year, then by Book name
        $query->with(['showObj','categories'])->orderBy('year', 'asc')->orderBy('title', 'asc');
        
        // Get all records for printing
        // $archives = $query->get();
        $archives = $query->paginate(12)->appends($request->all());
        // Get total counts
        $totalRecords = $query->count();
        $totalOwnedRecords = (clone $query)->where('owned', 1)->count();
        
        return view('admin.printView', compact('archives', 'show', 'totalRecords', 'totalOwnedRecords'));
    }
    
    public function bulkUpdateArchives(Request $request)
    {
        $request->validate([
            'archives' => 'required|array',
            'archives.*.id' => 'required|exists:archives,id',
            'archives.*.title' => 'nullable|string|max:255',
            'archives.*.year' => 'nullable|integer|max:' . now()->year,
            'archives.*.publisher' => 'nullable|string|max:255',
            'archives.*.pages' => 'nullable|integer|min:1',
            'archives.*.opt1' => 'nullable|string|max:255',
            'archives.*.opt2' => 'nullable|string|max:255',
            'archives.*.opt3' => 'nullable|string|max:255',
        ]);
        
        $updatedCount = 0;
        
        foreach ($request->input('archives') as $archiveData) {
            $archive = Archive::find($archiveData['id']);
            if ($archive) {
                $archive->update([
                    'title' => $archiveData['title'] ?? $archive->title,
                    'year' => $archiveData['year'] ?? $archive->year,
                    'publisher' => $archiveData['publisher'] ?? $archive->publisher,
                    'pages' => $archiveData['pages'] ?? $archive->pages,
                    'opt1' => $archiveData['opt1'] ?? $archive->opt1,
                    'opt2' => $archiveData['opt2'] ?? $archive->opt2,
                    'opt3' => $archiveData['opt3'] ?? $archive->opt3,
                ]);
                $updatedCount++;
            }
        }
        
        return redirect()->back()->with('success', "$updatedCount archives updated successfully!");
    }

    // Custom Queries Methods
    public function publicDomain(Request $request)
    {
        $query = Archive::query()
            ->where('owned', 1)
            ->with('showObj')
            ->orderBy('year', 'asc');

        $archives = $query->paginate(12);
        
        return view('admin.queries.publicDomain', compact('archives'));
    }

    public function booksPrintView(Request $request)
{
    $query = Archive::query()->with('showObj');
    
    // Filters
    if ($request->filled('searchName')) {
        $searchName = $request->input('searchName');
        $query->where(function($q) use ($searchName) {
            $q->where('title', 'like', '%' . $searchName . '%')
              ->orWhereHas('showObj', function($sq) use ($searchName) {
                  $sq->where('showTitle', 'like', '%' . $searchName . '%');
              });
        });
    }
    if ($request->filled('booksType')  && $request->input('booksType') == 'owned') {
        $query->where('owned', 1);
    }
    if ($request->filled('showId')) {
        $query->where('show', $request->input('showId'));
    }

    $query->orderBy('show', 'asc')->orderBy('year', 'desc')->orderBy('title', 'asc');

    if ($request->has('print') && $request->print == 1) {
        $archives = $query->take(2000)->get();
        $isPrint = true;
    } else {
        $archives = $query->paginate(12)->appends($request->all());
        $isPrint = false;
    }

$shows = addShow::orderBy('showTitle')->get();

return view('admin.queries.booksPrintView', compact('archives', 'shows', 'isPrint'));
}



    public function titlesWithNoBooks(Request $request)
    {
        $shows = addShow::whereNotExists(function($query) {
            $query->select(DB::raw(1))
                  ->from('archives')
                  ->whereRaw('archives.show = add_shows.id');
        })->orderBy('showTitle', 'asc')->paginate(12);
        
        return view('admin.queries.titlesWithNoBooks', compact('shows'));
    }

    public function missingData(Request $request)
    {
        $archives = Archive::whereNull('year')
            ->orWhereNull('publisher')
            ->with('showObj')
            ->orderBy('title', 'asc')
            ->paginate(12);
        
        $count = $archives->total();
        
        return view('admin.queries.missingData', compact('archives', 'count'));
    }

    public function showsINeed(Request $request)
    {
        $shows = addShow::whereNotExists(function($query) {
            $query->select(DB::raw(1))
                  ->from('archives')
                  ->whereRaw('archives.show = add_shows.id')
                  ->where('archives.owned', 1);
        })->orderBy('showTitle', 'asc')->paginate(12);
        
        foreach ($shows as $show) {
            $show->book_count = Archive::where('show', $show->id)
                ->where('title', 'not like', '%Various%')
                ->count();
        }
        
        return view('admin.queries.showsINeed', compact('shows'));
    }

    public function replacePages(Request $request)
    {
        $query = Archive::query()
            ->where('replace_pages', '!=', '')
            ->where('replace_pages', '!=', null)
            ->with('showObj')
            ->orderBy('title', 'asc');
        
        $archives = $query->paginate(12);
        
        return view('admin.queries.replacePages', compact('archives'));
    }


}

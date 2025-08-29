
@include('admin.layouts.header') 

<section>
    <div class="dashboard-widgets">
      <div class="left-widgets-wrapper">
        <!-- BOOK STATS -->
  <div class="widget-box">
    <div class="widget-header">📚 Books</div>
    <ul class="widget-list">
    @php
     $category1 = DB::table('archive_category')
    ->select('categories.name', DB::raw('COUNT(archive_category.category_id) AS archive_count'))
    ->leftJoin('categories', 'archive_category.category_id', '=', 'categories.id')
    ->join('archives', 'archive_category.archive_id', '=', 'archives.id')
    ->where('archives.owned', '=', 1)
    ->groupBy('archive_category.category_id', 'categories.name')
    ->orderBy('categories.name')
    ->get();

    $books= DB::table('archives')->get();
    $totalCategories = DB::table('categories')->count(); 
    $sampleImages = DB::table('sample_images')->count(); 
    $impressionImages = DB::table('sample_images')->sum('impressions');
    $totalShow = DB::table('add_shows')->count();  
    $totalOwned = DB::table('archives')->where('owned', 1)->selectRaw('FORMAT(COUNT(DISTINCT `show`), 0) AS total')->value('total');
    $pagesScanned = DB::table('archives')->where('owned', 1)->sum('pages');
    $publishedCount = DB::table('archives')->where('state', '1')->count();
    $unPublishedCount = DB::table('archives')->where('state', '2')->count();
    $ebooks =  DB::table('archives')->whereNotNull('footer')->where('footer', '!=', '')->count();
    $owned = DB::table('archives')->where('owned',1)->count();
    $totalCommnets = DB::table('comments')->count();
    $approvedCommnets = DB::table('comments')->where('status',1)->count();
    $unApprovedCommnets = DB::table('comments')->where('status',0)->count();
    $lastInsertedComment = DB::table('comments')->orderBy('id', 'desc')->pluck('name')->first();
    $lastInsertedDate = DB::table('comments')->orderBy('id', 'desc')->pluck('created_at')->first();
    $averageRating = DB::table('comments')->avg('rating');
    $averageRating = DB::table('comments')->avg('rating');
    $otherOwnedShows = DB::table('archives')->where('owned', 1)->distinct('show')->count('show');
    $archives = DB::table('archives')->select('coverImage', 'sampleImage')->get();
    $totalImageCount = 0; 
    $decoded = json_decode($archives, true);

    
    @endphp
      <li><strong>Total:</strong>{{ $books->count() }}</li>
      <li><strong>Published:</strong>{{ $publishedCount }}</li>
      <li><strong>Unpublished:</strong> <span class="highlight">{{ $unPublishedCount }}</span></li>
      <li><strong>Owned:</strong> <a href="#">{{ $owned }}</a></li>
      <li><strong>e-books:</strong> <a href="#">{{ $ebooks }} </a></li>
      <li><strong>Pages Scanned:</strong> {{ $pagesScanned }}</li>
      <li><strong>Other owned shows:</strong> {{ $otherOwnedShows }}</li>
      <li><strong>% ebooks:</strong> {{ round(($ebooks / $owned) * 100, 2) }}%  <span class="widget-note">(Goal: 40%)</span></li>
    </ul>
  </div>

  <!-- COMMENT STATS -->
  <div class="widget-box">
    <div class="widget-header">💬 Comments</div>
    <ul class="widget-list">
      <li><strong>Total:</strong>{{ $totalCommnets }}</li>
      <li><strong>Approved:</strong> {{ $approvedCommnets }}</li>
      <li><strong>Unapproved:</strong> {{ $unApprovedCommnets }}</li>
      <li><strong>Last Comment:</strong> <a href="#">{{$lastInsertedComment}}</a></li>
      <li><strong>Date:</strong>  {{ $lastInsertedDate }}</li>
      <li><strong>Avg. Rating:</strong> ⭐ {{ round($averageRating, 2)}}</li>
    </ul>
  </div>

  <!-- IMAGE STATS -->
  <div class="widget-box">
    <div class="widget-header">🖼️ Images</div>
    <ul class="widget-list">
      <li><strong>Total:</strong> {{  $sampleImages }}</li>
      <li><strong>Impressions:</strong>{{ $impressionImages }}</li>
    </ul>
  </div>
   <!-- OTHER STATS -->
<div class="widget-box">
  <div class="widget-header">📦 Other</div>
  <ul class="widget-list">
    <li><strong>Total Genres:</strong> <span class="highlight">{{ $totalCategories}}</span></li>
    <li><strong>Total Shows:</strong> <a href="#">{{ $totalShow }}</a></li>
    <li><strong>Owned Shows:</strong> <a href="#">{{ $totalOwned }}</a></li>
  </ul>
  <div style="margin-top: 10px;">
  <form method="POST" action="{{ route('admin.setOwnedDate') }}" name="set_date">
    @csrf
    <input type="submit" name="set_date" value="Owned Date" title="Owned Date" onclick="return confirm('Run 2 week date check on owned books?')">
  </form>
    <!-- <button class="owned-btn">Owned Date</button> -->
  </div>
</div>
      </div>
      <div class="right-widgets-wrapper">
        <!-- GENRES -->
  <div class="widget-box">
    <div class="widget-header">🎭 Genres (Owned Count)</div>
    <ul class="genre-list">

     @foreach($category1 as $category)
              <li>
               <span> 
                    {{ $category->name }}
               </span>
               <strong>:
                 {{ $category->archive_count }}</strong>
              </li>
              @endforeach

      <!-- <li><span>Anime / Manga</span> <strong>: 0</strong></li>
      <li><span>Cartoon Characters</span> <strong>: 0</strong></li>
      <li><span>Cartoon Series</span> <strong>: 0</strong></li>
      <li><span>Christmas</span> <strong>: 0</strong></li>
      <li><span>Easter</span> <strong>: 0</strong></li>
      <li><span>Educational</span> <strong>: 0</strong></li>
      <li><span>Halloween</span> <strong>: 0</strong></li>
      <li><span>Japanese Tokusatsu</span> <strong>: 0</strong></li>
      <li><span>Literature</span> <strong>: 0</strong></li>
      <li><span>Live Action Series</span> <strong>: 0</strong></li>
      <li><span>Movie</span> <strong>: 0</strong></li>
      <li><span>Paper Dolls</span> <strong>: 0</strong></li>
      <li><span>Preschool</span> <strong>: 0</strong></li>
      <li><span>Religious</span> <strong>: 0</strong></li>
      <li><span>Stop-Motion Animation</span> <strong>: 0</strong></li>
      <li><span>Super Heroes</span> <strong>: 0</strong></li>
      <li><span>The Comics</span> <strong>: 0</strong></li>
      <li><span>Toy Line</span> <strong>: 0</strong></li>
      <li><span>Valentines</span> <strong>: 0</strong></li>
      <li><span>Video Game Characters</span> <strong>: 0</strong></li> -->
    </ul>
  </div>
      </div> 
</div>

   </section> @include('admin.layouts.footer')
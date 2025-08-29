<div class="right-content">
          <div class="sidebar-section">
  <!-- E-Books Promo -->
  <div class="promo-box"> 
    <a href="https://www.retroreprints.com/shop-home/" class="yellow-button">
      <img src="{{asset('assets/images/ebooks_shop.jpg')}}" alt="Complete E-Books" style="width:100%; border: 1px solid #ccc;"></a>
  </div>

  <div class="book-highlight">
  {{-- @foreach ($seos as $seo)
    {!! $seo->adsense_code !!}
    @endforeach --}}

  </div>

  <div class="section-header">MAY WE SUGGEST…</div>
  <ul class="link-list stats-box list-unstyled"> 
  @foreach($showsSid as $show)
    <li>
        <a href="{{ url('show/' . $show->id . '/archives') }}">
        <!-- <a href="{{ route('frontend.getAllImages', ['id' => $show->id]) }}"> -->
            {{ $show->showTitle }} 
        </a>
    </li>
    @endforeach
  </ul>

  <div class="section-header">BOOK OF THE MOMENT</div> 
@if(isset($archiveRandamData))
    <div class="book-highlight">
        
        <!-- <p>Published: {{ \Carbon\Carbon::parse($archiveRandamData->created_at)->format('Y-m-d') }}</p>  -->
        @php
            $images = json_decode($archiveRandamData->coverImage, true);
        @endphp

        @if(is_array($images) && count($images) > 0)
          <a href="{{ route('archive.detailPage', ['id' => $archiveRandamData->id]) }}">
            <img src="{{ asset('storage/images/' . $images[0]) }}" alt="{{ $archiveRandamData->title }}" style="max-width: 110px;">
          </a>
        @else
          <a href="{{ route('archive.detailPage', ['id' => $archiveRandamData->id]) }}" >
            <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  alt="coverImage" style="max-width: 110px;">
          </a>
        @endif
        <h4>  <a href="{{ route('archive.detailPage', ['id' => $archiveRandamData->id]) }}">{{ $archiveRandamData->title }}</a></h4>
    </div>
@else
    <p>No data found.</p>
@endif

  <div class="section-header">LIBRARY STATS</div>
  <div class="stats-box">
    <p>
      <!-- Books Listed: <strong> {{ $totalImages }}</strong><br> -->
       Downloadable Books: <strong><a href="/retro/download-books"> {{$downloadablesBook}}</a></strong><br>
       Printable Images: <strong><a href="/retro/books-with-pages">{{$totalSampleImages}}</a></strong><br>
       Books Owned: <strong><a href="/retro/books-owned">{{$totalOwnedBooks }}</a></strong><br>
       Published: <strong>{{$totalPublishedBooks }}</strong><br>
     
  </div>

  <!-- <div class="section-header">Book Categories</div>
  <div class="stats-box">
    <p>Books Listed: <strong> {{ count($category) }}</strong><br></p>
    @foreach($category as $cat) 
    <a href="{{ route('frontend.archiveList', ['category' => $cat->id]) }}">{{ $cat->name }}</a><br>
    @endforeach
     
  </div> -->

  <div class="support-box">
    <a href="/retro/support-us" class="yellow-button">
      <img src="{{asset('assets/images/support_us.png')}}" alt="">
    </a>
  </div>
      </div>
          </div>
      </div>
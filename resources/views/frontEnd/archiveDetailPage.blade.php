@include('frontEnd.layout.header')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script>
  if (window.lightbox) {
    lightbox.option({
      resizeDuration: 200,
      fadeDuration: 200,
      imageFadeDuration: 200,
      wrapAround: true,
      showImageNumberLabel: false,
    });
  }
</script>
<style>
  .lb-close {
  display: block !important;
  opacity: 1 !important;
}
.lb-data .lb-close {
  right: 30px !important;
  position: absolute;
  top: -10px !important;
}
.lb-outerContainer {
  max-width: 90% !important;
  max-height: 90vh !important;
}
</style>
<div class="content-container">
  <div class="left-content">
    <section class="book-detail">
      <div class="section-heading">
        @if($archive->showObj->showTitle)
            <div class="category-description mb-3">
            <p align="left">Below is a thumbnail gallery of all of the books we currently have referenced for <u>{{$archive->showObj->showTitle}} </u>, with the oldest book at the top of the list, and the most recent at the bottom. Click on the cover image of a book to open the individial information page for that book, and to see if any sample reference images have been uploaded for it. If there are images you would like to add to the site or certain books you'd like to see become e-books, send us a message through our <a href="https://www.retroreprints.com/contact-us" target="_blank">Contact Us</a> page.</p>
               
            </div>
        @endif
      </div>
      <p class="book-intro">
        {{ strip_tags($archive->description ?? ' ') }}
      </p>

      <div class="book-header">
        <div class="breadcrumb">
          <a href="/home"><img src="{{ asset('assets/images/icon-home.png')}}" alt="Back Arrow" /></a>
          <div class="arrow-icon"><img src="{{ asset('assets/images/icon-grn-arrow.png')}}" alt="Back Arrow" /></div>
          <a href="{{ route('frontend.showArchives', ['showId' => $archive->showObj->id]) }}">{{ $archive->showObj->showTitle }}</a>
          <div class="arrow-icon"><img src="{{ asset('assets/images/icon-grn-arrow.png')}}" alt="Back Arrow" /></div>
          <span>{{ $archive->title }}</span>
        </div>
      </div>

      <div class="book-info-container">
        <div class="book-cover">
          @if(!empty($archive->images) && is_array($archive->images) && count($archive->images) > 0)
          <a href="{{ asset('storage/images/' . $archive->images[0]) }}" data-lightbox="archive-gallery" data-title="{{ $archive->title }}">
            <img src="{{ asset('storage/images/' . $archive->images[0]) }}" alt="Image" style="max-width: 200px; height: auto; cursor: zoom-in;">
          </a>
          @else
            <a href="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}" data-lightbox="archive-gallery" data-title="{{ $archive->title }}">
              <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  alt="Image" style="max-width: 200px; height: auto; cursor: zoom-in;">
            </a>
          @endif



        </div>
        <table class="book-details-table">
          <tbody>
            <tr>
              <td>Publisher:</td>
              <td><a  href="{{ route('frontend.archiveList', ['searchName' => $archive->publisher]) }}">{{ $archive->publisher}}</a></td>
              <td></td>
            </tr>

            <tr>
              <td>Year:</td>
              <td><a  href="{{ route('frontend.archiveList', ['searchName' => $archive->year]) }}">{{ $archive->year}}</a></td>
              <td></td>
            </tr>

            <tr>
              <td>Status:</td>
              <td>{{ $archive->status_name }}</td>
              <td></td>
            </tr>

            <tr>
              <td># of pages:</td>
              <td>{{ $archive->pages}}</td>
              <td></td>
            </tr>

            <tr>
              <td>Written By:</td>
              <td>{{ $archive->written_by}}</td>
              <td></td>
            </tr>

            <tr>
              <td>Drawn By:</td>
              <td>{{ $archive->drawn_by}}</td>
              <td></td>
            </tr>

            <tr>
              <td>Country:</td>
              <td>{{ $archive->country}}</td>
              <td></td>
            </tr>

            <tr>
              <td>Product Code:</td>
              <td>{{ $archive->product_code}}</td>
              <td class="market-links">
                <a href="{{ $archive->amazon_link}}" target="_blank"><img
                    src="{{ asset('assets/images/amazon.png')}}"
                    title="Amazon Search"
                    width="30" /></a>
                <a href="{{ $archive->ebay_link}}" target="_blank"><img
                    src="{{ asset('assets/images/ebay-icon.png')}}"
                    title="eBay Search"
                    width="30" /></a>
                <a href="{{ $archive->etsy_link}}" target="_blank"><img
                    src="{{ asset('assets/images/Etsy-icon.png')}}"
                    title="Etsy Search"
                    width="30" /></a>
                <a href="{{ $archive->mandarake_link}}" target="_blank"><img
                    src="{{ asset('assets/images/mandarake-icon.png')}}"
                    title="Mandarake Search"
                    width="30" /></a>
              </td>
            </tr>

            <tr>
              <td>Is it scanned?</td>
              <td>
                @switch($archive->owned)
                @case(0)
                <img
                  src="{{ asset('assets/images/thumbs_down.png') }}"
                  alt="No"
                  title="No"
                  width="40" />
                @break

                @case(1)
                <img
                  src="{{ asset('assets/images/thumbs_up.png') }}"
                  alt="Yes"
                  title="Yes"
                  width="40" />
                @break
                @endswitch
              </td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </div>
      @php
      $setting = $seos->first();
      @endphp
      <div class="social-share">
        @if(!empty($setting->twitter_url))
        <a class="social-icon" href="{{ $setting->twitter_url }}" target="_blank">
          <img src="{{ asset('assets/images/twitter.png') }}" alt="Twitter">
        </a>
        @endif

        @if(!empty($setting->facebook_url))
        <a class="social-icon" href="{{ $setting->facebook_url }}" target="_blank">
          <img src="{{ asset('assets/images/facebook.png') }}" alt="Facebook">
        </a>
        @endif

        @if(!empty($setting->pinterest_url))
        <a class="social-icon" href="{{ $setting->pinterest_url }}" target="_blank">
          <img src="{{ asset('assets/images/pintrest.png') }}" alt="Pinterest">
        </a>
        @endif

        <a class="social-icon" href="mailto:?subject=21%20Emon%20Coloring%20Book">
          <img src="{{ asset('assets/images/email.png') }}" alt="Email">
        </a>
      </div>
      @if (!empty($archive->footer))
      <div class="book-footer mt-3">
        {!! $archive->footer !!}
      </div>
      @endif
      @if($sampleImages->isNotEmpty())
      <div class="sample-images-heading">
        <p>Sample Images: {{ $sampleImages->count() }}</p>
      </div>
      <div class="sample-images-table-wrapper" style="overflow-x:auto;">
        <table class="sample-images-table" style="width:100%; border-collapse:collapse; margin-bottom:20px;">
          <thead>
            <tr style="background:#333; color:#fff;">
              <th style="padding:8px; border:1px solid #ccc;">Title</th>
              <th style="padding:8px; border:1px solid #ccc;">Date</th>
              <th style="padding:8px; border:1px solid #ccc;">Preview</th>
            </tr>
          </thead>
          <tbody>
          @foreach ($sampleImages as $image)
            @php $rowBg = $loop->index % 2 == 0 ? '#fff' : '#fcf8f3'; @endphp
            <tr style="background:#ccc">
                <td style="padding:8px; border:1px solid #ccc;">
                <a href="{{ route('sample.image', ['archive' => $image->archive_id,'title' => $image->title ?? 'Untitled', 'image' => $image->filename]) }}">
                        {{ $image->title ?? 'Untitled' }}
                    </a>
                </td>
                <td style="padding:8px; border:1px solid #ccc;">
                    {{ $image->date_added ?? '' }}
                </td>
                <td style="padding:8px; border:1px solid #ccc; text-align:center;">
                <a href="{{ route('sample.image', ['archive' => $image->archive_id,'title' => $image->title ?? 'Untitled', 'image' => $image->filename]) }}">
                        <img src="{{ asset('storage/images/' . $image->filename) }}" alt="Sample Image" style="max-width:80px; height:auto; border:1px solid #aaa;">
                    </a>
                </td>
            </tr>
        @endforeach
          </tbody>
        </table>
      </div>
      @else
      <div class="sample-images-heading">
        <p>No samples available.</p>
      </div>
      @endif





      <div class="comments-box">
        <h3>Recent Comments</h3>
        @if($comments->count())
        @foreach($comments as $comment)
        <div class="comment">
          <p class="comment-name">
            {{ $comment->name }} {{ \Carbon\Carbon::parse($comment->created_at)->format('d M Y, h:i A') }}
          </p>
          <p> @for ($i = 1; $i <= 5; $i++)
              @if ($i <=$comment->rating)
              ★
              @else
              ☆
              @endif
              @endfor
          </p>
          <p class="comment-text">{{ $comment->comment }}</p>
        </div>
        @endforeach
        @else
        <p>No comments yet.</p>
        @endif
      </div>


    </section>
    @include('frontEnd.layout.commentSection')


  </div>
  @include('frontEnd.layout.sidebar')



  {{-- Load reCAPTCHA script --}}
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

  @include('frontEnd.layout.footer')
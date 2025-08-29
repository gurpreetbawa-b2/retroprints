@include('frontEnd.layout.header')
<div class="content-container">
  <div class="left-content">
    <div class="container py-4" style="max-width: 900px;">
        <div class="text-center mt-4 mb-3">
            <h2 style="font-size:2.5rem; font-weight:400; letter-spacing:1px; text-decoration:underline;">Newest Samples</h2>
            <div style="width: 60px; height: 4px; background: #bbb; margin: 18px auto 0 auto; border-radius: 2px;"></div>
        </div>
        <div class="mb-4" style="text-align:left;">
        Below is a thumbnail gallery of all of the books that have had samples images uploaded in the last 30 days. If the list is empty, it means no samples have been added recently and our attention has been on other areas of the site. Keep checking back since there is always work being done on the site. Click on the cover image of a book to open the individual information page for that book, and to see if any sample reference images have been uploaded for it. If there are images you would like to add to the site, or certain books you'd like to see become e-books, send us a message through our <a href="/retro/contact-us">Contact Us</a> page.

        </div>
        @if(isset($newestArchives))
            <div class="text-center mb-4">
                <h2>
                    <span style="font-size:2.2rem; text-decoration:underline;">{{ method_exists($newestArchives, 'total') ? $newestArchives->total() : $newestArchives->count() }}</span>
                    Newest Samples
                </h2>
            </div>
            
            <div class="row justify-content-center">
                @foreach($newestArchives as $archive)
                <div class="{{ $seoData->cover_per_row }}  mb-2">
                        <div class="card h-100 shadow-sm border rounded">
                            <div class="text-center pt-3">
                                <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}">
                                    @if(!empty(json_decode($archive->coverImage)) && is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage)) > 0)
                                        <img src="{{ asset('storage/images/' . json_decode($archive->coverImage)[0]) }}" class="card-img-top mx-auto d-block" alt="Image" style="max-width: 140px; height: 200px; object-fit: cover;">
                                    @else

                                        <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  class="card-img-top mx-auto d-block" alt="Image" style="max-width: 140px; height: 200px; object-fit: cover;">
                                    @endif
                                    @if($archive->sampleImages->isNotEmpty())
                                    <img src="{{ asset('assets/images/info_img_icon.png') }}" height="20" width="20" style="float: right;margin-top: -15px;margin-left: -65px;position: absolute;" title="Images are Available">
                                    @endif
                                </a>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-center text-brown" style="color:#a0522d; font-weight:600;">
                                    <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" class="text-decoration-none" style="color:#a0522d;">{{ Str::limit($archive->title, 32) }}</a>
                                </h6>
                                <div class="text-center small text-muted">{{ $archive->showObj->showTitle }}</div>
                                
                                <ul class="list-unstyled mb-2 small text-center text-muted">
                                    <li><span class="fw-bold"></span> {{ $archive->year ?? 'N/A' }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 mb-4 d-none text-center">
                        <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}">
                            @if(!empty(json_decode($archive->coverImage)[0]))
                                <img src="{{ asset('storage/images/' . json_decode($archive->coverImage)[0]) }}" alt="{{ $archive->title }}" style="width:170px; height:220px; object-fit:cover; border:2px solid #ccc;">
                            @else
                                <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  alt="No Cover" style="width:170px; height:220px; object-fit:cover; border:2px solid #ccc;">
                            @endif
                        </a>
                        <div class="fw-bold mt-2">{{ $archive->title }}</div>
                        <div class="text-muted" style="font-size:0.98em;">{!! $archive->subtitle ?? $archive->description !!}</div>
                    </div>
                @endforeach
            </div>
            @if(method_exists($newestArchives, 'links'))
            <div class="mt-4 d-flex justify-content-center">
                {{ $newestArchives->links() }}
            </div>
            @endif
        @endif
    </div>
  </div>

  @include('frontEnd.layout.sidebar')
</div>
@include('frontEnd.layout.footer') 
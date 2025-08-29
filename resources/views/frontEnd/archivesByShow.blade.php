@include('frontEnd.layout.header')
<div class="content-container" style="width:100%; max-width:none; padding:0;">
    <div class="left-content w-100">
        <section class="archive-section">
            <div class="section-heading">
                <span class="section-title">Books for Show: <b>{{ $show->showTitle }}</b></span>
            </div>
            <div id="archive-list" class="row g-4">
                @forelse($archives as $archive)
                    <div class="col-md-3">
                        <div class="card h-100 shadow-sm border rounded">
                            <div class="text-center pt-3">
                                <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}">
                                @if(!empty(json_decode($archive->coverImage)) && is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage) ?? []) > 0)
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
                                <h5 class="card-title text-center text-brown" style="color:#a0522d; font-weight:600;">
                                    <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" class="text-decoration-none" style="color:#a0522d;">{{ Str::limit($archive->title, 32) }}</a>
                                </h5>
                                <!-- <ul class="list-unstyled mb-2 small">
                                    <li><span class="fw-bold">Published:</span> {{ $archive->year ?? 'N/A' }}</li>
                                </ul> -->
                            </div>
                        </div>
                    </div>
                @empty
                    <div>No archives found for this show.</div>
                @endforelse
            </div>
        </section>

</div>
@include('frontEnd.layout.sidebar')
</div>
@include('frontEnd.layout.footer')
<style>
.text-brown { color: #a0522d; }
</style> 
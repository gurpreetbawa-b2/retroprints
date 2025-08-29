@include('frontEnd.layout.header')

<div class="content-container">
    <div class="left-content">
        <section class="archive-section">
            <div class="section-heading">
            @if($selectedCategory)
                <div class="category-description mb-3">
                    <h2>{{ $selectedCategory->name }}</h2>
                    <p>{{ $selectedCategory->description }}</p>
                </div>
            @endif
            </div>
            <form id="archive-filter-form" class="archive-filter-form" method="GET">
                <div class="filter-row">
                    <input type="text" name="searchName" placeholder="Search all metadata (title, author, publisher, etc.)" value="{{ request('searchName') }}" class="" style="min-width:220px;">
                    <select name="category">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <select name="show">
                        <option value="">All Shows</option>
                        @foreach($shows as $show)
                            <option value="{{ $show->id }}" {{ request('show') == $show->id ? 'selected' : '' }}>{{ $show->showTitle }}</option>
                        @endforeach
                    </select>
                    <select name="year">
                        <option value="">All Years</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                    <select name="country">
                        <option value="">All Countries</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    </select>
                    <!-- <select name="sort" onchange="this.form.submit()">
                        <option value="">Sort by Title</option>
                        <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>A - Z</option>
                        <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Z - A</option>
                    </select> -->
                    <button type="submit" class="yellow-button">Search</button>
                </div>
            </form>
            <div id="archive-list" class="row g-4">
                @forelse($archives as $archive)
                    <div class="{{ $seoData->cover_per_row }}">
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
                                <h5 class="card-title text-center text-brown" style="color:#a0522d; font-weight:600;">
                                    <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" class="text-decoration-none" style="color:#a0522d;">{{ Str::limit($archive->title, 32) }}</a>
                                </h5>
                                <div class="text-center small text-muted">{{ $archive->showObj->showTitle }}</div>
                                <!-- <p class="card-text text-center mb-2" style="font-style:italic; font-weight:bold;">
                                    {{ Str::limit(strip_tags($archive->description), 50) }}
                                </p> -->
                                <ul class="list-unstyled mb-2 small text-center text-muted">
                                    <li><span class="fw-bold"></span> {{ $archive->year ?? 'N/A' }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <div>No archives found.</div>
                @endforelse
            </div>
            @if(method_exists($archives, 'links'))
            <div class="mt-4 d-flex justify-content-center">
                {{ $archives->links() }}
            </div>
            @endif
        </section>
    </div>
    @include('frontEnd.layout.sidebar')
    <!-- Sidebar removed for full width layout -->
</div>
@include('frontEnd.layout.footer')

<script>
$(function() {
    $('#archive-filter-form').on('submit', function(e) {
        // Optionally, you can do AJAX here for filtering without reload
        // e.preventDefault();
    });
});
</script>
<style>
.text-brown { color: #a0522d; }
.archive-grid { display: flex; flex-wrap: wrap; gap: 20px; }
.archive-card { background: #fff; border: 1px solid #ddd; padding: 16px; width: 300px; border-radius: 8px; }
.archive-title { font-weight: bold; font-size: 1.1em; margin-bottom: 8px; }
.archive-meta { color: #888; font-size: 0.95em; margin-bottom: 8px; }
.archive-desc { margin-bottom: 8px; }
.archive-footer { font-size: 0.9em; color: #555; display: flex; justify-content: space-between; }
.archive-filter-form .filter-row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
.archive-filter-form input, .archive-filter-form select { padding: 6px 8px; border: 1px solid #ccc; border-radius: 4px; }
/* .yellow-button { background: #f7c948; border: none; padding: 8px 16px; border-radius: 4px; color: #222; font-weight: bold; cursor: pointer; } */
</style> 
@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Public Domain Countdown</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info text-info" aria-hidden="true"></i>
                        <span class="font-weight-bold">This is the order the books will fall into public domain - 95 years (or earlier) from original copyright year</span>
                    </p>
                </div>
                <div class="card-body">
                    <!-- Results Counter -->
                    <div class="alert alert-info mb-4">
                        <strong>{{ $archives->total() }}</strong> books found
                        @if($archives->hasPages())
                            <span class="ms-3">Page {{ $archives->currentPage() }} of {{ $archives->lastPage() }}</span>
                        @endif
                    </div>

                    <!-- Grid Layout -->
                    <div class="row">
                        @forelse($archives as $archive)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body p-3 text-center">
                                        <!-- Show Title -->
                                        <h6 class="card-title mb-2 text-primary font-weight-bold">
                                            {{ $archive->showObj->showTitle ?? 'N/A' }}
                                        </h6>
                                        
                                        <!-- Thumbnail -->
                                        <div class="mb-3">
                                        @if(!empty(json_decode($archive->coverImage)) && is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage)) > 0)
                                        <img src="{{ asset('storage/images/' . json_decode($archive->coverImage)[0]) }}" class="img-fluid"  alt="Image" style="max-height: 200px; object-fit: cover;">
                                        @else
                                            <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  class="img-fluid"  alt="Image" style="max-height: 200px; object-fit: cover;">
                                        @endif
                                        </div>
                                        
                                        <!-- Book Info -->
                                        <div class="book-info">
                                            <p class="text-sm mb-1"><strong>{{ $archive->title }}</strong></p>
                                            <p class="text-xs text-secondary">
                                                @if($archive->year)
                                                    PD: {{ $archive->year + 95 }}
                                                @else
                                                    PD: N/A
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <p class="text-sm text-secondary mb-0">No owned books found</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($archives->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $archives->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s;
    border: 1px solid #e9ecef;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.book-info {
    min-height: 60px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

@media print {
    .card-header, .alert, .pagination {
        display: none !important;
    }
    .card {
        break-inside: avoid;
        border: 1px solid #000 !important;
    }
}
</style>

@include('admin.layouts.footer') 
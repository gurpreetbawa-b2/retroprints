@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Missing Data</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info text-info" aria-hidden="true"></i>
                        <span class="font-weight-bold">{{ $count }} books with missing Year and/or Publisher data</span>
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
                            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body p-3">
                                        <div class="d-flex">
                                            <div class="me-3">
                                                <a href="{{ route('admin.edit', $archive->id) }}" class="text-decoration-none">
                                                    @if(!empty(json_decode($archive->coverImage)) && is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage)) > 0)
                                                    <img src="{{ asset('storage/images/' . json_decode($archive->coverImage)[0]) }}" class="img-fluid"  alt="Image" style="max-height: 200px; object-fit: cover;">
                                                    @else
                                                        <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  class="img-fluid"  alt="Image" style="max-height: 200px; object-fit: cover;">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="card-title mb-2 text-primary">
                                                    {{ $archive->showObj->showTitle ?? 'N/A' }}
                                                </h6>
                                                <p class="text-sm mb-2"><strong>{{ $archive->title }}</strong></p>
                                                
                                                <div class="missing-data-info">
                                                    <div class="mb-1">
                                                        <span class="text-xs text-secondary">Year:</span>
                                                        @if($archive->year)
                                                            <span class="text-xs text-success">{{ $archive->year }}</span>
                                                        @else
                                                            <span class="text-xs text-danger">Missing</span>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-secondary">Publisher:</span>
                                                        @if($archive->publisher)
                                                            <span class="text-xs text-success">{{ $archive->publisher }}</span>
                                                        @else
                                                            <span class="text-xs text-danger">Missing</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <p class="text-sm text-secondary mb-0">No books with missing data found</p>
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

.missing-data-info {
    min-height: 40px;
}
</style>

@include('admin.layouts.footer') 
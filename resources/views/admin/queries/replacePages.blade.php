@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Replace Pages</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info text-info" aria-hidden="true"></i>
                        <span class="font-weight-bold">Books with replace pages information</span>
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

                    <!-- Print View -->
                    <div class="print-view" id="printView">
                        <div class="row">
                            @foreach($archives as $archive)
                                <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body p-3">
                                            <div class="d-flex">
                                                <div class="me-3">
                                                    @if(!empty(json_decode($archive->coverImage)) && is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage)) > 0)
                                                    <img src="{{ asset('storage/images/' . json_decode($archive->coverImage)[0]) }}" class="img-fluid"  alt="Image" style="max-height: 200px; object-fit: cover;">
                                                    @else
                                                        <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"  class="img-fluid"  alt="Image" style="max-height: 200px; object-fit: cover;">
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">{{ $archive->showObj->showTitle ?? 'N/A' }}</h6>
                                                    <p class="text-sm mb-1"><strong>{{ $archive->title }}</strong></p>
                                                    <p class="text-xs text-secondary mb-1">{{ $archive->publisher ?? 'N/A' }}</p>
                                                    <p class="text-xs text-secondary mb-1">{{ $archive->year ?? 'N/A' }}</p>
                                                    <div class="mt-2">
                                                        <small class="text-info">
                                                            <strong>Replace Pages:</strong><br>
                                                            {{ $archive->replace_pages }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Pagination -->
                    @if($archives->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $archives->links() }}
                        </div>
                    @endif

                    <!-- Print Button -->
                    <div class="mt-4">
                        <button onclick="window.print()" class="btn btn-success">
                            <i class="fas fa-print me-2"></i>Print View
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .card-header, .btn, .alert, .pagination {
        display: none !important;
    }
    .print-view {
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
        break-inside: avoid;
    }
}
</style>

@include('admin.layouts.footer') 
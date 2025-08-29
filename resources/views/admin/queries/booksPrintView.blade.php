@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                {{-- Only show header + filters if NOT print mode --}}
                @if(!$isPrint)
                <div class="card-header pb-0">
                    <h6>All Books - Print View</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info text-info"></i>
                        <span class="font-weight-bold">Configure print settings and filters</span>
                    </p>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('queries.booksPrintView') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Header Text</label>
                                <input type="text" name="header" class="form-control"
                                       value="{{ request('header') }}" placeholder="Optional header text">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Footer Text</label>
                                <input type="text" name="footer" class="form-control"
                                       value="{{ request('footer') }}" placeholder="Optional footer text">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Books per Row</label>
                                <select name="booksPerRow" class="form-control">
                                    <option value="3" {{ request('booksPerRow') == '3' ? 'selected' : '' }}>3</option>
                                    <option value="4" {{ request('booksPerRow') == '4' ? 'selected' : '' }}>4</option>
                                    <option value="5" {{ request('booksPerRow') == '5' ? 'selected' : '' }}>5</option>
                                    <option value="6" {{ request('booksPerRow') == '6' ? 'selected' : '' }}>6</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Select Books Types</label>
                                <select name="booksType" class="form-control">
                                    <option value="all" {{ request('booksType') == 'all' ? 'selected' : '' }}>All</option>
                                    <option value="owned" {{ request('booksType') == 'owned' ? 'selected' : '' }}>Owned</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Show/Genre</label>
                                <select name="showId" class="form-control">
                                    <option value="">All Shows</option>
                                    @foreach($shows as $show)
                                        <option value="{{ $show->id }}" {{ request('showId') == $show->id ? 'selected' : '' }}>
                                            {{ $show->showTitle }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Search</label>
                                <input type="text" name="searchName" class="form-control"
                                       value="{{ request('searchName') }}" placeholder="Book or show title">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Continue</button>
                                <a href="{{ route('queries.booksPrintView') }}" class="btn btn-secondary">Clear Filters</a>
                            </div>
                        </div>
                    </form>

                    <!-- Results Counter -->
                    <div class="alert alert-info mb-4">
                        <strong>{{ $archives->total() }}</strong> books found
                        @if($archives->hasPages())
                            <span class="ms-3">Page {{ $archives->currentPage() }} of {{ $archives->lastPage() }}</span>
                        @endif
                    </div>
                @endif

                    <!-- Print View -->
                    <div class="print-view" id="printView">
                        @if(request('header'))
                            <div class="text-center mb-4">
                                <h3>{{ request('header') }}</h3>
                            </div>
                        @endif

                        <div class="row">
                            @foreach($archives as $archive)
                                <div class="col-lg-{{ 12 / (request('booksPerRow', 4)) }} col-md-6 col-sm-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body p-3">
                                            <div class="d-flex">
                                                <div class="me-3">
                                                @if(!empty(json_decode($archive->coverImage)) && is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage)) > 0)
                                                    <img src="{{ asset('storage/images/' . json_decode($archive->coverImage)[0]) }}"
                                                         class="img-fluid" alt="Image"
                                                         style="max-height: 200px; object-fit: cover;">
                                                @else
                                                    <img src="{{ $seoData->default_cover_image? asset($seoData->default_cover_image) : asset('assets/images/default_cover.png') }}"
                                                         class="img-fluid" alt="Image"
                                                         style="max-height: 200px; object-fit: cover;">
                                                @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">{{ $archive->showObj->showTitle ?? 'N/A' }}</h6>
                                                    <p class="text-sm mb-1"><strong>{{ $archive->title }}</strong></p>
                                                    <p class="text-xs text-secondary mb-1">{{ $archive->publisher ?? 'N/A' }}</p>
                                                    <p class="text-xs text-secondary mb-1">{{ $archive->year ?? 'N/A' }}</p>
                                                    @if($archive->opt1)
                                                        <p class="text-xs text-secondary mb-0">{{ $archive->opt1 }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(request('footer'))
                            <div class="text-center mt-4">
                                <p class="text-muted">{{ request('footer') }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Pagination + Print Button only if NOT print --}}
                    @if(!$isPrint && $archives->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $archives->links() }}
                        </div>
                    @endif

                    @if(!$isPrint)
                        <div class="mt-4">
                            <button onclick="openPrintWindow()" class="btn btn-success">
                                <i class="fas fa-print me-2"></i> Print View
                            </button>
                        </div>
                    @endif

                @if(!$isPrint)
                </div> {{-- close card-body only for non-print --}}
                @endif

            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .sidenav {
        display: none !important;
        visibility: hidden !important;
        width: 0 !important;
        max-width: 0 !important;
        overflow: hidden !important;
    }
    .main-content {
        margin-left: 0 !important; /* expand content full width */
        width: 100% !important;
    }
     .card-header, .btn, form, .alert, .pagination {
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
<style>
@media screen {
    /* Only apply in the new print window */
    body.print-mode .sidenav {
        display: none !important;
    }
    body.print-mode .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }
}
</style>
@if($isPrint)
<style>
    .sidenav {
        display: none !important;
        visibility: hidden !important;
        width: 0 !important;
        max-width: 0 !important;
        overflow: hidden !important;
    }
    .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }
</style>
@endif

@include('admin.layouts.footer')

<script>
function openPrintWindow() {
    // copy current filters
    let queryString = new URLSearchParams(window.location.search);
    queryString.set("print", "1"); // load print mode (all records)

    // open new window
    let printWindow = window.open(
        "{{ route('queries.booksPrintView') }}?" + queryString.toString(),
        "_blank",
        "width=1200,height=800,scrollbars=yes,resizable=yes"
    );

    // trigger print after load
    printWindow.onload = function() {
        printWindow.focus();
        printWindow.print();
    };
}
</script>

<script>
if (new URLSearchParams(window.location.search).get("print") === "1") {
    document.body.classList.add("print-mode");
}
</script>

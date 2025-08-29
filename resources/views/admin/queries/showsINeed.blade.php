@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Shows I Need</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info text-info" aria-hidden="true"></i>
                        <span class="font-weight-bold">{{ $shows->count() }} shows without any owned books</span>
                    </p>
                </div>
                <div class="card-body">
                    <!-- Results Counter -->
                    <div class="alert alert-info mb-4">
                        <strong>{{ $shows->total() }}</strong> shows found
                        @if($shows->hasPages())
                            <span class="ms-3">Page {{ $shows->currentPage() }} of {{ $shows->lastPage() }}</span>
                        @endif
                    </div>

                    <!-- Grid Layout -->
                    <div class="row">
                        @forelse($shows as $show)
                            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h6 class="card-title mb-0 text-primary font-weight-bold">
                                                <a href="{{ route('listing.getAllArchives') }}?showId={{ $show->id }}" 
                                                   class="text-decoration-none">
                                                    {{ $show->showTitle }}
                                                </a>
                                            </h6>
                                            <div class="dropdown">
                                                <button class="btn btn-link text-secondary p-0" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.editShow', $show->id) }}">
                                                            <i class="fas fa-edit me-2"></i>Edit Show
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('listing.getAllArchives') }}?showId={{ $show->id }}">
                                                            <i class="fas fa-list me-2"></i>List Books
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('frontend.showArchives', $show->id) }}" target="_blank">
                                                            <i class="fas fa-external-link-alt me-2"></i>View Live
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <div class="show-info">
                                            <div class="mb-2">
                                                <span class="badge bg-info text-white">
                                                    <i class="fas fa-book me-1"></i>
                                                    {{ $show->book_count }} books (excluding "Various" titles)
                                                </span>
                                            </div>
                                            <p class="text-xs text-muted mb-0">
                                                <i class="fas fa-calendar me-1"></i>
                                                Added: {{ $show->created_at ? $show->created_at->format('M j, Y') : 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <p class="text-sm text-secondary mb-0">All shows have owned books</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($shows->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $shows->links() }}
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

.show-info {
    min-height: 60px;
}
</style>

@include('admin.layouts.footer') 
@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Titles with No Books</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info text-info" aria-hidden="true"></i>
                        <span class="font-weight-bold">Show titles that don't have any books associated with them</span>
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
                                                {{ $show->showTitle }}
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
                                                        <a class="dropdown-item" href="{{ route('admin.viewArchives') }}?showId={{ $show->id }}">
                                                            <i class="fas fa-plus me-2"></i>Add Book
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.destroyShow', $show->id) }}" 
                                                              method="POST" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('Are you sure you want to delete this show?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash me-2"></i>Delete Show
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <div class="show-info">
                                            <p class="text-sm text-secondary mb-2">
                                                <i class="fas fa-building me-1"></i>
                                                {{ $show->productionCo ?? 'No production company' }}
                                            </p>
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
                                <p class="text-sm text-secondary mb-0">All shows have books associated with them</p>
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
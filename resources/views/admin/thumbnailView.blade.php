@include('admin.layouts.header')
<style>
  nav.flex.items-center.justify-between {
    margin-top: 55px;
  }
  .archive-item {
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    background: #fff;
  }
  .thumbnail-container {
    width: 120px;
    height: 160px;
    margin-right: 15px;
    float: left;
  }
  .link-section {
    margin-right: 15px;
    float: left;
  }
  .thumbnail-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 4px;
  }
  .metadata-fields {
    margin-left: 135px;
  }
  .form-group {
    margin-bottom: 10px;
  }
  .form-group label {
    font-weight: bold;
    font-size: 12px;
    color: #666;
    margin-bottom: 2px;
  }
  .form-control {
    font-size: 14px;
    padding: 6px 8px;
  }
  .action-icons {
    margin-left: 10px;
  }
  .action-icons a {
    margin-right: 5px;
    color: #666;
  }
  .action-icons a:hover {
    color: #333;
  }
  .bulk-update-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
  }
  .owned-star-postion{
    position: relative;
    bottom: 20px;
    float: right;
    right: 5px;
  }
</style>

@if(session('success'))
<div class="alert alert-success mt-2">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger mt-2">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between">
          <div>
            <h4>@if($show) {{ $show->showTitle }} Books @else All Books @endif - Thumbnail View</h4>
            <p class="mb-0">Total Records: {{ $totalRecords }}</p>
            <p>Total Owned Records: {{ $totalOwnedRecords }}</p>
          </div>
          <div>
            <a href="{{ route('listing.getAllArchives', request()->query()) }}" class="btn btn-primary">List View</a>
            <a href="{{ route('admin.printView', request()->query()) }}" class="btn btn-secondary" target="_blank">Print View</a>
          </div>
        </div>
        
        <div class="card-body">
          <form action="{{ route('admin.bulkUpdateArchives') }}" method="POST" id="bulkUpdateForm">
            @csrf
            @foreach($archives as $archive)
              <div class="archive-item">
                <div class="thumbnail-container">
                  @php
                    $images = json_decode($archive->coverImage, true);
                    $imageUrl = $images && count($images) > 0    ? asset('storage/images/' . $images[0])    : ($seoData->default_cover_image         ? asset($seoData->default_cover_image)         : asset('assets/images/default_cover.png'));
                  @endphp
                  <img src="{{ $imageUrl }}" alt="{{ $archive->title }}" onerror="this.src='{{ asset('assets/images/default_cover.png') }}'">
                  @if($archive->owned)
                      <i class="fa-solid fa-star text-warning owned-star-postion"></i>
                      @endif
                </div>
                <div class="metadata-fields">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="title_{{ $archive->id }}">Book Name</label>
                        <div class="d-flex align-items-center">
                          <input type="text" class="form-control" name="archives[{{ $archive->id }}][title]" value="{{ $archive->title }}" id="title_{{ $archive->id }}">
                          
                        </div>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="year_{{ $archive->id }}">Year</label>
                        <input type="number" class="form-control" name="archives[{{ $archive->id }}][year]" value="{{ $archive->year }}" id="year_{{ $archive->id }}">
                      </div>
                    </div>
                  </div>
                  
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="publisher_{{ $archive->id }}">Publisher</label>
                        <input type="text" class="form-control" name="archives[{{ $archive->id }}][publisher]" value="{{ $archive->publisher }}" id="publisher_{{ $archive->id }}">
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="pages_{{ $archive->id }}"># Pages</label>
                        <input type="number" class="form-control" name="archives[{{ $archive->id }}][pages]" value="{{ $archive->pages }}" id="pages_{{ $archive->id }}">
                      </div>
                    </div>
                  </div>
                  
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="opt1_{{ $archive->id }}">Opt1 (Price)</label>
                        <input type="text" class="form-control" name="archives[{{ $archive->id }}][opt1]" value="{{ $archive->opt1 }}" id="opt1_{{ $archive->id }}">
                      </div>
                    </div>
                    
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="opt2_{{ $archive->id }}">Opt2 (ISBN)</label>
                        <input type="text" class="form-control" name="archives[{{ $archive->id }}][opt2]" value="{{ $archive->opt2 }}" id="opt2_{{ $archive->id }}">
                      </div>
                    </div>
                    
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="opt3_{{ $archive->id }}">Opt3 (Keywords)</label>
                        <input type="text" class="form-control" name="archives[{{ $archive->id }}][opt3]" value="{{ $archive->opt3 }}" id="opt3_{{ $archive->id }}">
                      </div>
                    </div>
                  </div>
                  <div class="link-section">
                  
                </div>
                  <input type="hidden" name="archives[{{ $archive->id }}][id]" value="{{ $archive->id }}">
                </div>
                
                <div style="clear: both;"></div>
                <div class="action-icons">
                            <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" target="_blank" title="Live View">
                              <i class="fa-solid fa-earth-americas text-3xl"></i>
                            </a>
                            <a href="#" onclick="setClipboard(`{{ route('archive.detailPage', ['id' => $archive->id]) }}`)" title="Copy Link">
                              <i class="fa-solid fa-copy text-warning text-3xl"></i>
                            </a>
                          </div>
              </div>
            @endforeach
            
            <div class="bulk-update-btn">
              <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Are you sure you want to update all {{ count($archives) }} archives?')">
                <i class="fas fa-save"></i> Save All Changes
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(function() {
    // Show a temporary success message
    const btn = event.target.closest('a');
    const originalIcon = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-check"></i>';
    setTimeout(() => {
      btn.innerHTML = originalIcon;
    }, 1000);
  });
}
</script>

@include('admin.layouts.footer') 
@include('admin.layouts.header')
<style>
  nav.flex.items-center.justify-between {
    margin-top: 55px;
  }
</style>
@if(session('success'))
<div class="alert alert-success mt-2">{{ session('success') }}</div>
@endif
@if($errors->has('error'))
@foreach ($errors->all() as $error)
<div class="alert alert-danger mt-2">{{ $error }}</div>
@endforeach
@endif
<div class="container-fluid py-4">
  <a class="btn btn-primary" href="{{ route('admin.viewArchives') }}">Add</a>
  @if(request('searchName'))
  @php
  $queryParams = request()->except('searchName', 'page'); // Remove searchName & page params
  @endphp
  <a href="{{ route('listing.getAllArchives', $queryParams) }}" class="btn btn-danger float-end">Show All</a>
  @endif
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex justify-content-between ">
          <div class="d-flex justify-content-end gap-3">
            <div class="align-items-start">
              <h4> @if($show) {{ $show->showTitle }} Books: @else Book Listing @endif </h5>
                <div class="d-flex align-items-center gap-3 mt-4">

                  <p >Total Records: {{ $totalRecords }}</p>
                  <p>Total Owned Records: {{ $totalOwnedRecords }}</p>

                  <div class="align-items-start d-block">
                    <a href="{{ route('admin.thumbnailView', request()->query()) }}" class="btn btn-primary">
                      Thumbnail View
                    </a>
                    <a href="{{ route('admin.printView', request()->query()) }}" class="btn btn-secondary" target="_blank">
                      Print View
                    </a>
                  </div>
                </div>
            </div>
            @if($show)
            <a href="{{ route('admin.editShow', $show->id) }}" class="text-2xl text-secondary mx-1" title="Edit">
              <i class="fas fa-edit"></i>
            </a>
            <a href="{{ route('frontend.showArchives', ['showId' => $show->id]) }}" class="text-2xl mx-1" target="_blank" title="Live View">
              <i class="fa-solid fa-earth-americas"></i>
            </a>
            <a class="text-2xl btn-link  text-warning mx-1" title="Copy Link" onclick="setClipboard(`{{ route('frontend.showArchives', ['showId' => $show->id]) }}`)">
              <i class="fa-solid fa-copy"></i>
            </a>
            @endif
          </div>
          <form class="ps-3" method="GET" action="{{ route('listing.getAllArchives') }}">
            <div class="d-flex justify-content-end mb-3">
              <!-- Search by Name -->
              <div class="me-3">
                <label for="searchName" class="form-label">Search by Name:</label>
                <input type="text" id="searchName" name="searchName" class="form-control" placeholder="Enter name to search" value="{{ request('searchName') }}">
              </div>

              <button id="filterBtn" class="btn btn-primary align-self-end mb-0">Filter Data</button>
            </div>
            @foreach(request()->except('searchName', 'page') as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
          </form>

        </div>


        <div class="card-body px-0 pt-0 pb-2">

          <div style="overflow-y: auto;" class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th></th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Year</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">PD</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">State</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Category</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Images</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                </tr>
              </thead>
              <tbody>
                @if($archiveData->isEmpty())
                <tr>
                  <td colspan="9" class="text-center">
                    <p class="text-xs" style="color: #f97316; font-size:16px !important; font-weight: bold;margin-top:15px;">
                      No data found
                    </p>
                  </td>
                </tr>
                @else
                @foreach($archiveData as $archive)
                <tr>
                  <td>
                    <div class="d-flex justify-content-center">
                      @if($archive->owned)
                      <i class="fa-solid fa-star text-warning"></i>
                      @endif
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $archive->id }}</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <span class="mb-0 text-sm">{{ $archive->title }}</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <span class="mb-0 text-sm">{{ $archive->year }}</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <span class="mb-0 text-sm">{{ str_replace('s', '', $archive->year) + 95 }}</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <span class="mb-0 text-sm">{{ $archive->state==1?"Published":"Unpublished" }}</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="text-xs font-weight-bold mb-0">
                      @if($archive->categories && $archive->categories->count())
                      {{ $archive->categories->pluck('name')->join(', ') }}
                      @else
                      N/A
                      @endif
                    </span>
                  </td>
                  <td class="align-middle text-center">
                    <span class="text-secondary text-xs font-weight-bold">{{ $archive->sampleImages->count() }}</span>
                  </td>
                  <td class="align-middle text-center">
                    <a href="{{ route('admin.show',$archive->id)}}" class="text-primary mx-1" title="View">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('admin.edit',$archive->id)}}" class="text-warning mx-1" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route('admin.addImages',$archive->id)}}" class="text-secondary mx-1" title="Add Images">
                      <i class="fa-solid fa-images"></i>
                    </a>
                    <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" class=" mx-1" target="_blank" title="Live View">
                      <i class="fa-solid fa-earth-americas"></i>
                    </a>
                    <button class="btn btn-link p-0 m-0 text-warning mx-1" title="Copy Link" onclick="setClipboard(`{{ route('archive.detailPage', ['id' => $archive->id]) }}`)">
                      <i class="fa-solid fa-copy"></i>
                    </button>
                    <form action="{{ route('admin.archives.destroy', $archive->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-link p-0 m-0 text-danger mx-1" title="Delete" onclick="return confirm('Are you sure you want to delete this item?');">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach

                <tr>
                  <td colspan="6" class="text-center">
                    {{ $archiveData->links() }}
                  </td>
                </tr>
                @endif



              </tbody>
            </table>

          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-12">
              <h6 class="text-center">
                Set ALL the statuses at once.
              </h6>
              <hr class="border-dark">
              <div class="d-flex justify-content-center mx-auto">
                @foreach($allStatus as $status)
                <div class="mx-3">
                  @php
                  $queryParams = request()->except('_token'); // Get current GET params (excluding CSRF token if any)
                  @endphp

                  <form action="{{ route('admin.setAllStatus') }}{{ count($queryParams) ? '?' . http_build_query($queryParams) : '' }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="status" value="{{ $status->id }}">
                    <button class="all-archieve-st-btn @if($status->name == 'Out of Print') bg-danger @elseif($status->name == 'Upcoming Release') bg-warning @else bg-success @endif text-white p-3 rounded-pill"
                      title="Set status to {{ $status->name }} for  {{ $show ? $show->showTitle : 'All' }}"
                      onclick="return confirm('Are you sure you want to update Status?');">

                    </button>
                  </form>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer pt-3  ">
    <div class="container-fluid">
      <div class="row align-items-center justify-content-lg-between">
        <div class="col-lg-6 mb-lg-0 mb-4">
          <div class="copyright text-center text-sm text-muted text-lg-start">
            © <script>
              document.write(new Date().getFullYear())
            </script>,
            made with by
            <a href="" class="font-weight-bold" target="_blank">Archive Retroreprints</a>
          </div>
        </div>

      </div>
    </div>
  </footer>
</div>
</main>

@include('admin.layouts.footer')
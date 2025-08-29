@include('admin.layouts.header') 
 <style>
  nav.flex.items-center.justify-between {
    margin-top: 55px;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if($errors->has('error'))
    @foreach ($errors->all() as $error) 
        <div class="alert alert-danger mt-2">{{ $error }}</div>
    @endforeach
    @endif
 <div class="container-fluid py-4">
  <a  class="btn btn-primary" href="{{ route('admin.viewShowForm') }}">Add</a>
  @if(request('searchName'))
            <a href="{{ route('listing.getAllShow') }}" class="btn btn-danger float-end">Show All</a>
            @endif
      <div class="row">
        
        <div class="col-12">
          <div class="card mb-4" >
            <div class="card-header pb-0 d-flex justify-content-between ">
              <h6>Show Listing</h6>
             <p>Total Shows: {{ $totalRecords }}</p>
              <form class="ps-3" method="GET" action="{{ route('listing.getAllShow') }}">  
            <div class="d-flex justify-content-end mb-3">
            <!-- Search by Name -->
            <div class="me-3">
              <label for="searchName" class="form-label">Search by Name:</label>
              <input type="text" id="searchName"  name="searchName" class="form-control" placeholder="Enter name to search" value="{{ request('searchName') }}">
            </div> 
           
            <button id="filterBtn" class="btn btn-primary align-self-end mb-0">Filter Data</button>
            
          </div></form>
          
            </div>

           
            <div class="card-body px-0 pt-0 pb-2"> 

              <div style=" overflow-y: auto;" class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Show Title</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Total Books</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Total Owned Books</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                    </tr>
                  </thead>
                  <tbody> 
                  @if($showData->isEmpty())
    <tr>
        <td colspan="6" class="text-center">
            <p class="text-xs" style="color: #f97316; font-size:16px !important; font-weight: bold;margin-top:15px;">
                No data found
            </p>
        </td>
    </tr>
@else
    @foreach($showData as $show)  
        <tr>
            <td>
                <div class="d-flex px-2 py-1">
                    <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $show->showTitle }}</h6>
                    </div>
                </div>
            </td>
          
            <td class="align-middle text-center">
                <span class="text-secondary text-xs font-weight-bold">{{ $show->total_books }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-secondary text-xs font-weight-bold">{{ $show->total_owned_books }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-secondary text-xs font-weight-bold">{{ $show->created_at }}</span>
            </td>
            <td class="align-middle text-center">
                <!-- <a href="" class="text-primary mx-1" title="View">
                    <i class="fas fa-eye"></i>
                </a>-->
                <a href="{{ route('admin.editShow', $show->id) }}" class="text-warning mx-1" title="Edit">
                    <i class="fas fa-edit"></i>
                </a> 
                <a href="{{ route('listing.getAllArchives',['showId' => $show->id]) }}" class="text-warning mx-1" title="All Books">
                    <i class="fas fa-book"></i>
                </a> 
                <a href="{{ route('admin.viewArchives' , ['showId' => $show->id]) }}" class="text-warning mx-1" title="Add New Book">
                <i class="fa-solid fa-address-book"></i>
                </a> 
                <a href="{{ route('frontend.showArchives', ['showId' => $show->id]) }}" class=" mx-1" target="_blank" title="Live View">
                  <i class="fa-solid fa-earth-americas"></i>
                </a> 
                <button class="btn btn-link p-0 m-0 text-warning mx-1" title="Copy Link"     onclick="setClipboard(`{{ route('frontend.showArchives', ['showId' => $show->id]) }}`)">
                  <i class="fa-solid fa-copy"></i>
                </button>
                <form action="{{ route('admin.destroyShow', $show->id) }}" method="POST" style="display:inline;">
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
            {{ $showData->links() }}
        </td>
    </tr>
@endif


               
                  </tbody>
                </table>
                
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
                made with  by
                <a href="" class="font-weight-bold" target="_blank">Archive Retroreprints</a>
              </div>
            </div>
           
          </div>
        </div>
      </footer>
    </div>
  </main>
 
  @include('admin.layouts.footer')
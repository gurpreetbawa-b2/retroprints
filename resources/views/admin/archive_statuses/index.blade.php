@include('admin.layouts.header')
<style>
  nav.flex.items-center.justify-between {
    margin-top: 55px;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

 <div class="container-fluid py-4">
 <h3>Manage Archive Statuses</h3>
 @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
 <a href="{{ route('archive-statuses.create') }}" class="btn btn-primary mb-3">Add New Status</a>

      <div class="row">
        
        <div class="col-12">
          <div class="card mb-4" >
            <div class="card-header pb-0 d-flex justify-content-between ">
              <h6>Manage Books Statuses</h6>
              
              <form class="ps-3" method="GET" action="{{ route('archive-statuses.index') }}">  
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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th> 
                    </tr>
                  </thead>
                  <tbody> 
                  @if($statuses->isEmpty())
    <tr>
        <td colspan="6" class="text-center">
            <p class="text-xs" style="color: #f97316; font-size:16px !important; font-weight: bold;margin-top:15px;">
                No data found
            </p>
        </td>
    </tr>
@else
    @foreach($statuses as $status)  
        <tr>
            <td>
                <div class="d-flex px-2 py-1">
                    <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $status->name }}</h6>
                    </div>
                </div>
            </td>
          
            <td class="align-middle text-center">
                <!-- <a href="" class="text-primary mx-1" title="View">
                    <i class="fas fa-eye"></i>
                </a>-->
                        <a href="{{ route('archive-statuses.edit', $status) }}" class=" mx-1 btn btn-sm btn-warning"> 
                            <i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('archive-statuses.destroy', $status) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this status?')">
                            <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="2" class="text-center">
            {{ $statuses->links() }}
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

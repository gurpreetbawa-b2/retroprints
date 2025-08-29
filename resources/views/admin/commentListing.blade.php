@include('admin.layouts.header') 
 <style>
  nav.flex.items-center.justify-between {
    margin-top: 55px;
}

    .status-select option.pending {
        color: black;
    }

    .status-select option.approved {
        color: green;
    }

    .status-select option.rejected {
        color: red;
    }

    .status-select {
        color: black; 
    }

    .status-select.approved {
        color: green;
    }

    .status-select.rejected {
        color: red;
    }

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@php
    use Illuminate\Support\Str;
@endphp
 <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4" > 
            <div class="card-header pb-0 d-flex justify-content-between ">
              <h6>Comment Listing</h6> 
              <form class="ps-3" method="GET" action="{{ route('comments.addComments') }}">  
            <div class="d-flex justify-content-end mb-3">
            <div class="me-3">
              <label for="searchName" class="form-label">Search by Name:</label>
              <input type="text" id="searchName"  name="searchName" class="form-control" placeholder="Enter name to search" value="{{ request('searchName') }}">
            </div> 
           
            <button id="filterBtn" class="btn btn-primary align-self-end mb-0">Filter Data</button>
          </div></form>
          
            </div>

           
            <div class="card-body px-0 pt-0 pb-2"> 

              <div style="overflow-y: auto;" class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Comment</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">IP</th>

                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th> 
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th> 
                    </tr>
                  </thead>
                  <tbody> 
                  @if($commentData->isEmpty())
    <tr>
        <td colspan="6" class="text-center">
            <p class="text-xs" style="color: #f97316; font-size:16px !important; font-weight: bold;margin-top:15px;">
                No data found
            </p>
        </td>
    </tr>
@else
    @foreach($commentData as $comment)  
        <tr>
            <td>
                <div class="d-flex px-2 py-1">
                    <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $comment->name }}</h6>
                    </div>
                </div>
            </td>
            <td>
                <h6 class="text-xs font-weight-bold mb-0">{{ Str::words($comment->comment, 10, '...') }} </h6>
            </td>
            <td class="align-middle text-center">
                <span class="text-secondary text-xs font-weight-bold">{{ $comment->created_at }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-secondary text-xs font-weight-bold">{{ $comment->poster_ip }}</span>
            </td>
            <td class="align-middle text-center">
        <form action="{{ route('listing.comments') }}" method="GET" style="display: inline;">
            @csrf
            <input type="hidden" name="comment_id" value="{{ $comment->id }}">
            <select name="status" onchange="this.form.submit()" 
                class="status-select {{ 
                    $comment->status == 1 ? 'approved' : (
                        $comment->status == 2 ? 'rejected' : ''
                    ) 
                }}">
                <option value="0" class="pending" {{ $comment->status == 0 ? 'selected' : '' }}>Pending</option>
                <option value="1" class="approved" {{ $comment->status == 1 ? 'selected' : '' }}>Approved</option>
                <option value="2" class="rejected" {{ $comment->status == 2 ? 'selected' : '' }}>Rejected</option>
            </select>
        </form>
    </td>

            <td class="align-middle text-center">
               <a href="{{ route('admin.showComment', $comment->id)}}" class="text-warning mx-1" title="View">
                    <i class="fas fa-edit"></i>
                </a> 
                <a href="{{ route('archive.detailPage', ['id' => $comment->archive_id]) }}" class=" mx-1" target="_blank" title="Live View">
                  <i class="fa-solid fa-earth-americas"></i>
                </a> 
                <button class="btn btn-link p-0 m-0 text-warning mx-1" title="Copy Link"     onclick="setClipboard(`{{ route('archive.detailPage', ['id' => $comment->archive_id]) }}`)">
                  <i class="fa-solid fa-copy"></i>
                </button>
                <form action="{{ route('admin.destroyComment', $comment->id) }}" method="POST" style="display:inline;">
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
            {{ $commentData->links() }}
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
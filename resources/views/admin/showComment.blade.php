@include('admin.layouts.header')  
<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
        <a href="{{ url()->previous() }}" class="btn btn-primary">Back</a>
        <a href="{{ route('archive.detailPage', ['id' => $comment->archive_id]) }}" class=" mx-1" target="_blank" title="Live View">
          <i class="fa-solid fa-earth-americas text-3xl"></i>
        </a> 
        <button class="btn btn-link p-0 m-0 text-warning mx-1" title="Copy Link"     onclick="setClipboard(`{{ route('archive.detailPage', ['id' => $comment->archive_id]) }}`)">
          <i class="fa-solid fa-copy text-3xl pb-3"></i>
        </button>
        <div class="card-header pb-0 d-flex justify-content-between ">
        <h6>Edit Comment</h6>
       </div>

       <form action="{{ route('admin.updateComment', $comment->id) }}" method="POST">
        @csrf
        @method('PUT')

    {{-- Name --}}
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $comment->name) }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $comment->email) }}">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Site --}}
    <div class="mb-3">
        <label for="site" class="form-label">Site</label>
        <input type="url" class="form-control @error('site') is-invalid @enderror" id="site" name="site" value="{{ old('site', $comment->site) }}">
        @error('site')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Rating --}}
    <div class="mb-3">
        <label for="rating" class="form-label">Rating (1-5)</label>
        <input type="number" min="1" max="5" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" value="{{ old('rating', $comment->rating) }}">
        @error('rating')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Comment --}}
    <div class="mb-3">
        <label for="comment" class="form-label">Comment</label>
        <textarea class="form-control @error('comment') is-invalid @enderror" id="comment" name="comment" rows="5">{{ old('comment', $comment->comment) }}</textarea>
        @error('comment')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="0" {{ old('status', $comment->status) == 0 ? 'selected' : '' }}>Pending</option>
            <option value="1" {{ old('status', $comment->status) == 1 ? 'selected' : '' }}>Approved</option>
            <option value="2" {{ old('status', $comment->status) == 2 ? 'selected' : '' }}>Rejected</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div>
        <button type="submit" class="btn btn-success">Save</button>
    </div>

    </form>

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
  
  </div>

  @include('admin.layouts.footer')
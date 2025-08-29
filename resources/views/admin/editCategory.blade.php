@include('admin.layouts.header') 


<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
        <div class="card-header pb-0 d-flex justify-content-between ">
        <h6>Update Category</h6>
       </div>

       <form action="{{ route('admin.updateCategory',$category->id) }}" method="POST">
       @csrf 
       @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $category->name }}" placeholder="Enter category name">
        
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
    <label for="description" class="form-label">Category Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" 
              id="description" 
              name="description" 
              rows="4" 
              placeholder="Enter category description">{!! $category->description !!}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


    <button type="submit" class="btn btn-primary">Update</button> 
    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif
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
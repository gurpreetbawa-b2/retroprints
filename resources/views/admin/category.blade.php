@include('admin.layouts.header') 


<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
        <div class="card-header pb-0 d-flex justify-content-between ">
        <h6>Add Category</h6>
       </div>

       <form action="{{ route('categories.addCategory') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="categoryName" class="form-label">Category Name</label>
        <input type="text" class="form-control @error('categoryName') is-invalid @enderror" id="categoryName" name="categoryName" value="{{ old('categoryName') }}" placeholder="Enter category name">
        
        @error('categoryName')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
    <label for="categoryDescription" class="form-label">Category Description</label>
    <textarea class="form-control @error('categoryDescription') is-invalid @enderror" 
              id="categoryDescription" 
              name="categoryDescription" 
              rows="4" 
              placeholder="Enter category description">{{ old('categoryDescription') }}</textarea>

    @error('categoryDescription')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


    <button type="submit" class="btn btn-primary">Submit</button> 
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
@include('admin.layouts.header') 


<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
        <div class="card-header pb-0 d-flex justify-content-between ">
        <h6>Add Show</h6>
       </div>

       <form action="{{ route('admin.addShow') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="showTitle" class="form-label">Show Title </label>
        <input type="text" class="form-control @error('showTitle') is-invalid @enderror" id="showTitle" name="showTitle" value="{{ old('showTitle') }}" placeholder="Enter show Title">
        
        @error('showTitle')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
    <label for="productionCo" class="form-label">Production Co.</label>
    <input type="text" class="form-control @error('productionCo') is-invalid @enderror" id="productionCo" name="productionCo" value="{{ old('productionCo') }}" placeholder="Enter production Co">

    @error('productionCo')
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
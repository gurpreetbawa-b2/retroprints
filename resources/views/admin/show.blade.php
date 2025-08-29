@include('admin.layouts.header')  
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
        <a href="{{ url()->previous() }}" class="btn btn-primary">Back</a>

        <div class="card-header pb-0 d-flex justify-content-between ">
        <h6>Data Representation</h6>
       </div>


    {{-- Title --}}
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $archive->title }}" placeholder="Enter title">
      
    </div>


     <div class="form-check mb-3">
     <input class="form-check-input @error('owned') is-invalid @enderror"
           type="checkbox"
           id="owned"
           name="owned"
           value="on"
           {{ old('owned', $archive->owned) ? 'checked' : '' }}>
    <label class="form-check-label" for="owned">Owned?</label>
</div>

<div class="form-check mb-3">
<input class="form-check-input @error('replace_pages') is-invalid @enderror"
           type="checkbox"
           id="replace_pages"
           name="replace_pages"
           value="on"
           {{ old('replace_pages', $archive->replace_pages) ? 'checked' : '' }}>
    <label class="form-check-label" for="replace_pages">Replace Pages?</label>
</div>

    {{-- Description --}}
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="summernote" name="description" rows="5" placeholder="Enter description">{!! $archive->description !!}</textarea>
      
    </div>

    {{-- Upload New Images --}}


    {{-- Image Preview Container --}}
    <div class="mb-3"> 
        <div id="image-preview" class="d-flex flex-wrap gap-3"></div>
    </div>

    {{-- Show Existing Images (Only until new files selected) --}}
    @php
        $images = json_decode($archive->image, true);
    @endphp
    @if($images && count($images))
        <div class="mb-3" id="existing-images">
            <label class="form-label">Current Images</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach($images as $image)
                    <div style="width: 150px;">
                        <img src="{{ asset('storage/images/' . $image) }}" class="img-thumbnail" style="width: 100%; height: auto;">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

 

{{-- JavaScript for Preview --}}
<script>
    function previewImages(event) {
        const previewContainer = document.getElementById('image-preview');
        const existingImages = document.getElementById('existing-images');

        // Clear previous previews and hide old images
        previewContainer.innerHTML = '';
        if (existingImages) existingImages.style.display = 'none';

        const files = event.target.files;
        if (files) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('img-thumbnail');
                    img.style.width = '150px';
                    img.style.marginRight = '10px';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    }
</script>
   
<div class="mb-3">
    <label for="date" class="form-label">Date</label>
    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ $archive->date }}">
    
</div>
    {{-- Category --}}
<div class="mb-3">
    <label for="publisher" class="form-label">Category</label>
    <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="Category" name="Category" value="{{ optional($archive->categories)->pluck('name')->implode(', ') }}" placeholder="Enter Category" readonly>
    
</div>
 


    {{-- Publisher --}}
<div class="mb-3">
    <label for="publisher" class="form-label">Publisher</label>
    <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" value="{{ $archive->publisher }}" placeholder="Enter publisher">
    
</div>

{{-- Year --}}
<div class="mb-3">
    <label for="year" class="form-label">Year</label>
    <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ $archive->year }}" placeholder="Enter year">
  
</div>



{{-- Status --}}
<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    @php($statuses = \App\Models\ArchiveStatus::orderBy('name')->get())
    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
        <option value="">Select Value</option>
        @foreach($statuses as $status)
            <option value="{{ $status->id }}" {{ (old('status', is_numeric($archive->status) ? (int)$archive->status : optional(\App\Models\ArchiveStatus::where('name', $archive->status)->first())->id) == $status->id) ? 'selected' : '' }}>{{ $status->name }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="state" class="form-label">State</label>
    <select class="form-control @error('state') is-invalid @enderror" id="state" name="state">
        <option value="">Select Value</option>
        <option value="1" {{ old('state', $archive->state) == '1' ? 'selected' : '' }}>Published</option>
        <option value="2" {{ old('state', $archive->state) == '2' ? 'selected' : '' }}>Unpublished</option>
    </select>
    @error('state')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Number of Pages --}}
<div class="mb-3">
    <label for="pages" class="form-label">Number of Pages</label>
    <input type="number" class="form-control @error('pages') is-invalid @enderror" id="pages" name="pages" value="{{ $archive->pages }}" placeholder="Enter number of pages">
  
</div>

{{-- Written By --}}
<div class="mb-3">
    <label for="written_by" class="form-label">Written By</label>
    <input type="text" class="form-control @error('written_by') is-invalid @enderror" id="written_by" name="written_by" value="{{ $archive->written_by }}" placeholder="Enter author's name">
  
</div>

{{-- Drawn By --}}
<div class="mb-3">
    <label for="drawn_by" class="form-label">Drawn By</label>
    <input type="text" class="form-control @error('drawn_by') is-invalid @enderror" id="drawn_by" name="drawn_by" value="{{ $archive->drawn_by }}" placeholder="Enter illustrator's name">
   
</div>

{{-- Country --}}
<div class="mb-3">
    <label for="country" class="form-label">Country</label>
    <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ $archive->country }}" placeholder="Enter country">
   
</div>

{{-- Product Code --}}
<div class="mb-3">
    <label for="product_code" class="form-label">Product Code</label>
    <input type="text" class="form-control @error('product_code') is-invalid @enderror" id="product_code" name="product_code" value="{{ $archive->product_code }}" placeholder="Enter product code">
   
</div>



<div class="mb-3">
    <label for="opt1" class="form-label">Opt 1 (Price)</label>
    <input type="text" class="form-control @error('opt1') is-invalid @enderror" id="opt1" name="opt1" value="{{ $archive->opt1 }}" placeholder="Enter price">
    @error('opt1')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="opt2" class="form-label">Opt 2 (ISBN)</label>
    <input type="text" class="form-control @error('opt2') is-invalid @enderror" id="opt2" name="opt2" value="{{ $archive->opt2 }}" placeholder="Enter ISBN">
    @error('opt2')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="opt3" class="form-label">Opt 3 (Keywords)</label>
    <input type="text" class="form-control @error('opt3') is-invalid @enderror" id="opt3" name="opt3" value="{{ $archive->opt3 }}" placeholder="Enter keywords">
    @error('opt3')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Amazon Link --}}
<div class="mb-3">
    <label for="amazon_link" class="form-label">Amazon Link</label>
    <input type="url" class="form-control @error('amazon_link') is-invalid @enderror" id="amazon_link" name="amazon_link" value="{{ $archive->amazon_link }}" placeholder="Enter Amazon URL">
  
</div>

{{-- eBay Link --}}
<div class="mb-3">
    <label for="ebay_link" class="form-label">eBay Link</label>
    <input type="url" class="form-control @error('ebay_link') is-invalid @enderror" id="ebay_link" name="ebay_link" value="{{ $archive->ebay_link }}" placeholder="Enter eBay URL">
   
</div>

{{-- Etsy Link --}}
<div class="mb-3">
    <label for="etsy_link" class="form-label">Etsy Link</label>
    <input type="url" class="form-control @error('etsy_link') is-invalid @enderror" id="etsy_link" name="etsy_link" value="{{ $archive->etsy_link }}" placeholder="Enter Etsy URL">
 
</div>

{{-- Mandarake Link --}}
<div class="mb-3">
    <label for="mandarake_link" class="form-label">Mandarake Link</label>
    <input type="url" class="form-control @error('mandarake_link') is-invalid @enderror" id="mandarake_link" name="mandarake_link" value="{{ $archive->mandarake_link }}" placeholder="Enter Mandarake URL">
 
</div>

{{-- footer --}}
<div class="mb-3">
    <label for="footer" class="form-label">Footer</label>
    <input type="text" class="form-control @error('footer') is-invalid @enderror" id="footer" name="footer" value="{{ $archive->footer }}" placeholder="Enter footer">
 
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
  
  </div>
  <script>
      $('#summernote').summernote({
        placeholder: 'Enter description here...',
        tabsize: 2,
        height: 120,
   
      });
    </script>
  @include('admin.layouts.footer')
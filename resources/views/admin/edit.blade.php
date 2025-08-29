@include('admin.layouts.header') 

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>



<div class="container-fluid py-4">
<a href="{{ url()->previous() }}" class="btn btn-primary">Back</a>  

      <div class="row"> 
        <div class="col-12">
        <div class="card-header pb-0 d-flex justify-content-start ">
        <h6>Edit Page</h6>
        <div class="">
            <a class="mx-4" href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" target="_blank" title="Live View">
                <i class="fa-solid fa-earth-americas text-3xl"></i>
            </a>
            <a class="mx-4"href="#" onclick="setClipboard(`{{ route('archive.detailPage', ['id' => $archive->id]) }}`)" title="Copy Link">
                <i class="fa-solid fa-copy text-warning text-3xl"></i>
            </a>
            <a href="{{ route('admin.addImages',$archive->id)}}" class="text-secondary mx-4" title="Add Images">
                <i class="fa-solid fa-images text-3xl"></i>
            </a>
            <a href="{{ route('listing.getAllArchives',['showId' => $archive->show]) }}" class="text-warning mx-1" title="All Books">
                <i class="fas fa-book text-3xl"></i>
            </a> 
        </div>
        </div>
       </div>
       
       {{-- Success Message --}}

       @if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
<form action="{{ route('admin.update',$archive->id)}}" method="POST" enctype="multipart/form-data">
    @csrf 
    @method('PUT')
    {{-- Title --}}
    
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $archive->title }}" placeholder="Enter title">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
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
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
   
    {{-- Dropdown to select image type --}}

    
    <div class="mb-3">
        <label for="imageTypeSelect" class="form-label">Select Image Type</label>
        <select class="form-select" id="imageTypeSelect">
            <option value="">-- Select --</option>
            <option value="cover" @if(is_array(json_decode($archive->coverImage)) && count(json_decode($archive->coverImage)) > 0) selected @endif>Cover Image</option>
            <option value="sample" @if(is_array(json_decode($archive->sampleImage)) && count(json_decode($archive->sampleImage)) > 0) selected @endif>Sample Image</option>
        </select>
    </div>



    {{-- Cover Image Field --}}
    <div class="mb-3 d-none" id="coverImageContainer">
        <label for="coverImage" class="form-label">Cover Images</label>
        <input type="file" class="form-control @error('coverImage.*') is-invalid @enderror" id="coverImage" name="coverImage[]" multiple>
        <div class="preview-container mt-2" id="coverImagePreview"></div>
        @error('coverImage.*')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>



    {{-- Sample Image Field --}}

    <div class="mb-3 d-none" id="sampleImageContainer">
        <label for="sampleImage" class="form-label">Sample Images</label>
        <input type="file" class="form-control @error('sampleImage.*') is-invalid @enderror" id="sampleImage" name="sampleImage[]" multiple>
        <div class="preview-container mt-2" id="sampleImagePreview"></div>
        @error('sampleImage.*')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Styles --}}
<style>
    .preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .preview-box {
        position: relative;
        width: 100px;
        height: 100px;
    }

    .preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .remove-btn {
        position: absolute;
        top: -8px;
        right: -8px;
        background: red;
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 12px;
        width: 20px;
        height: 20px;
        cursor: pointer;
        line-height: 18px;
        text-align: center;
    }
</style>

{{-- JavaScript --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageTypeSelect = document.getElementById('imageTypeSelect');
        const imageTypeInput = document.getElementById('imageTypeInput');
        const cover = document.getElementById('coverImageContainer');
        const sample = document.getElementById('sampleImageContainer');

        function toggleImageType(value) {
            cover.classList.add('d-none');
            sample.classList.add('d-none');

            if (value === 'cover') cover.classList.remove('d-none');
            if (value === 'sample') sample.classList.remove('d-none');

            imageTypeInput.value = value;
        }

        toggleImageType(imageTypeSelect.value);

        imageTypeSelect.addEventListener('change', function () {
            toggleImageType(this.value);
        });
    });

    function handleImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const previewContainer = document.getElementById(previewId);
        let fileArray = [];

        input.addEventListener('change', function () { 
            previewContainer.innerHTML = '';
            fileArray = Array.from(this.files);

            fileArray.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const previewBox = document.createElement('div');
                    previewBox.classList.add('preview-box');

                    const img = document.createElement('img');
                    img.src = e.target.result;

                    const removeBtn = document.createElement('button');
                    removeBtn.innerText = '×';
                    removeBtn.classList.add('remove-btn');
                    removeBtn.addEventListener('click', () => {
                        fileArray.splice(index, 1);
                        const dt = new DataTransfer();
                        fileArray.forEach(f => dt.items.add(f));
                        input.files = dt.files;
                        previewBox.remove();
                    });

                    previewBox.appendChild(img);
                    previewBox.appendChild(removeBtn);
                    previewContainer.appendChild(previewBox);
                };
                reader.readAsDataURL(file);
            });
        });
    } 
    handleImagePreview('coverImage', 'coverImagePreview');
    handleImagePreview('sampleImage', 'sampleImagePreview');
</script>


    {{-- Image Preview Container --}}
    <div class="mb-3">
        <label class="form-label">Image Preview</label>
        <div id="image-preview" class="d-flex flex-wrap gap-3"></div>
    </div>

    {{-- Show Existing Images (Only until new files selected) --}}
    @php
        // Check if sampleImage is a valid array with values
        if(is_array(json_decode($archive->sampleImage, true)) && count(json_decode($archive->sampleImage, true)) > 0) {
            $images = json_decode($archive->sampleImage, true);
        }
        // Check if coverImage is a valid array with values
        else if(is_array(json_decode($archive->coverImage, true)) && count(json_decode($archive->coverImage, true)) > 0) {
            $images = json_decode($archive->coverImage, true);
        }
        else {
            $images = [];
        }
    @endphp
    @if($images && count($images))
        <div class="mb-3" id="existing-images">
            <label class="form-label">Current Images</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach($images as $image)
                    <div class="preview-box" data-image="{{ $image }}">
                        <img src="{{ asset('storage/images/' . $image) }}" class="img-thumbnail" style="width: 100%; height: auto;">
                        <button type="button" class="remove-btn remove-existing-image" title="Remove">&times;</button>
                    </div>
                @endforeach
            </div>
        </div>
        @else
        <p> No image found.</p>
    @endif

 

{{-- JavaScript for Preview --}}

<script>
    document.querySelectorAll('.remove-existing-image').forEach(btn => {
        btn.addEventListener('click', function () {
            const box = this.closest('.preview-box');
            const imageName = box.getAttribute('data-image');

            // Remove the preview visually
            box.remove();

            // Track deleted images
            let deleted = document.getElementById('deleted_images');
            let current = deleted.value ? JSON.parse(deleted.value) : [];

            if (!current.includes(imageName)) {
                current.push(imageName);
                deleted.value = JSON.stringify(current);
            }
        });
    });
</script>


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
        <label for="show" class="form-label">Show</label>
        <select id="show" name="show" class="form-select">
        <option value="">None</option> 
            @foreach($show as $show) 
                <option value="{{ $show->id }}"  @if($show->id == $archive->show) selected @endif >{{ $show->showTitle }}</option>
            @endforeach
        </select>
    </div>

<div class="mb-3">
    <label for="date" class="form-label">Date</label>
    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ $archive->date }}">
    @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<!-- Track which image type was previously saved -->
<input type="hidden" name="previous_image_type" value="{{ is_array(json_decode($archive->coverImage)) ? 'cover' : (is_array(json_decode($archive->sampleImage)) ? 'sample' : '') }}">

<!-- Track selected image type (will be updated on change) -->
<input type="hidden" name="imageType" id="imageTypeInput" value="{{ is_array(json_decode($archive->coverImage)) ? 'cover' : (is_array(json_decode($archive->sampleImage)) ? 'sample' : '') }}">

<!-- Track which existing images are deleted via preview -->
<input type="hidden" name="deleted_images[]" id="deleted_images" value="">


    {{-- Category --}}
    <div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <select id="categorySelect" multiple class="form-select">
        @php
            $selectedCategories = $archive->categories ? $archive->categories->pluck('id')->all() : [];
        @endphp
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="selectedCategories" class="form-label">Selected Categories</label>
    <input type="text" id="selectedCategories" class="form-control" value="{{ collect($categories)->whereIn('id', $selectedCategories)->pluck('name')->implode(', ') }}" readonly>
    <input type="hidden" id="selectedCategoryIds" name="category" value="{{ implode(',', $selectedCategories) }}">
    @error('category')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<script>
    const categorySelect = document.getElementById('categorySelect');
    const selectedCategoriesInput = document.getElementById('selectedCategories');
    const selectedCategoryIdsInput = document.getElementById('selectedCategoryIds');

    categorySelect.addEventListener('change', function () {
        const selectedOptions = Array.from(categorySelect.selectedOptions); 
        const selectedNames = selectedOptions.map(option => option.text);
        selectedCategoriesInput.value = selectedNames.join(', '); 
        const selectedIds = selectedOptions.map(option => option.value);
        selectedCategoryIdsInput.value = selectedIds.join(',');
    });
</script>

    {{-- Publisher --}}
<div class="mb-3">
    <label for="publisher" class="form-label">Publisher</label>
    <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" value="{{ $archive->publisher }}" placeholder="Enter publisher">
    @error('publisher')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Year --}}
<div class="mb-3">
    <label for="year" class="form-label">Year</label>
    <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ $archive->year }}" placeholder="Enter year">
    @error('year')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@php
    $statuses = \App\Models\ArchiveStatus::orderBy('name')->get();
@endphp
<div class="mb-3">
    <label for="status" class="form-label">Status</label>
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
    @error('pages')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Written By --}}
<div class="mb-3">
    <label for="written_by" class="form-label">Written By</label>
    <input type="text" class="form-control @error('written_by') is-invalid @enderror" id="written_by" name="written_by" value="{{ $archive->written_by }}" placeholder="Enter author's name">
    @error('written_by')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Drawn By --}}
<div class="mb-3">
    <label for="drawn_by" class="form-label">Drawn By</label>
    <input type="text" class="form-control @error('drawn_by') is-invalid @enderror" id="drawn_by" name="drawn_by" value="{{ $archive->drawn_by }}" placeholder="Enter illustrator's name">
    @error('drawn_by')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Country --}}
<div class="mb-3">
    <label for="country" class="form-label">Country</label>
    <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ $archive->country }}" placeholder="Enter country">
    @error('country')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Product Code --}}
<div class="mb-3">
    <label for="product_code" class="form-label">Product Code</label>
    <input type="text" class="form-control @error('product_code') is-invalid @enderror" id="product_code" name="product_code" value="{{ $archive->product_code }}" placeholder="Enter product code">
    @error('product_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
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
    @error('amazon_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- eBay Link --}}
<div class="mb-3">
    <label for="ebay_link" class="form-label">eBay Link</label>
    <input type="url" class="form-control @error('ebay_link') is-invalid @enderror" id="ebay_link" name="ebay_link" value="{{ $archive->ebay_link }}" placeholder="Enter eBay URL">
    @error('ebay_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Etsy Link --}}
<div class="mb-3">
    <label for="etsy_link" class="form-label">Etsy Link</label>
    <input type="url" class="form-control @error('etsy_link') is-invalid @enderror" id="etsy_link" name="etsy_link" value="{{ $archive->etsy_link }}" placeholder="Enter Etsy URL">
    @error('etsy_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Mandarake Link --}}
<div class="mb-3">
    <label for="mandarake_link" class="form-label">Mandarake Link</label>
    <input type="url" class="form-control @error('mandarake_link') is-invalid @enderror" id="mandarake_link" name="mandarake_link" value="{{ $archive->mandarake_link }}" placeholder="Enter Mandarake URL">
    @error('mandarake_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- footer --}}
<div class="mb-3">
    <label for="footer" class="form-label">Footer</label>
    <input type="text" class="form-control @error('footer') is-invalid @enderror" id="footer" name="footer" value="{{ $archive->footer }}" placeholder="Enter footer">
 
</div>

{{-- Submit --}}
    <button type="submit" class="btn btn-primary">Update</button>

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

  <script>
      $('#summernote').summernote({
        placeholder: 'Enter description here...',
        tabsize: 2,
        height: 120,
   
      });
    </script>
  @include('admin.layouts.footer')
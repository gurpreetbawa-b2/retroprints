@include('admin.layouts.header') 

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>



<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
        <div class="card-header pb-0 d-flex justify-content-between ">
        <h6>Add Data</h6>
       </div>


       {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
<form action="{{ route('admin.addArchives')}}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Title --}}
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Enter title">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>


    <div class="form-check mb-3">
    <input class="form-check-input @error('owned') is-invalid @enderror" type="checkbox" id="owned" name="owned" {{ old('owned') ? 'checked' : '' }}>
    <label class="form-check-label" for="owned">Owned?</label>
</div>

<div class="form-check mb-3">
    <input class="form-check-input @error('replace_pages') is-invalid @enderror" type="checkbox" id="replace_pages" name="replace_pages" {{ old('replace_pages') ? 'checked' : '' }}>
    <label class="form-check-label" for="replace_pages">Replace Pages?</label>
</div>


    {{-- Description --}}
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="summernote" name="description" rows="5" placeholder="Enter description">{{ old('description') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

   {{-- Dropdown to select image type --}}
<div class="mb-3">
    <label for="imageType" class="form-label">Select Image Type</label>
    <select class="form-select" id="imageType">
        <option value="">-- Select --</option>
        <option value="cover">Cover Image</option>
        <option value="sample">Sample Image</option>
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
    document.getElementById('imageType').addEventListener('change', function () {
        const cover = document.getElementById('coverImageContainer');
        const sample = document.getElementById('sampleImageContainer');

        cover.classList.add('d-none');
        sample.classList.add('d-none');

        if (this.value === 'cover') {
            cover.classList.remove('d-none');
        } else if (this.value === 'sample') {
            sample.classList.remove('d-none');
        }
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

<div class="mb-3">
    <label for="show" class="form-label">Show</label>
    <select id="show" name="show" class="form-select">
    <option value="">None</option> 
        @foreach($show as $showItem) 
            <option value="{{ $showItem->id }}" {{$selectedShow == $showItem->id ? 'selected' : ''}}>{{ $showItem->showTitle }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <select id="categorySelect" multiple class="form-select">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="selectedCategories" class="form-label">Selected Categories</label>
    <input type="text" id="selectedCategories" class="form-control" readonly>
</div>

<!-- Hidden input to store selected category IDs -->
<input type="hidden" name="category" id="selectedCategoryIds">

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


    <!-- <div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->name }}" {{ old('category') == $category->name ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> -->

<div class="mb-3">
    <label for="date" class="form-label">Date</label>
    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date' , date('Y-m-d')) }}">
    @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


    {{-- Publisher --}}
<div class="mb-3">
    <label for="publisher" class="form-label">Publisher</label>
    <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" value="{{ old('publisher') }}" placeholder="Enter publisher">
    @error('publisher')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Year --}}
<div class="mb-3">
    <label for="year" class="form-label">Year</label>
    <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year') }}" placeholder="Enter year">
    @error('year')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Status --}}
@php
    $statuses = \App\Models\ArchiveStatus::orderBy('name')->get();
@endphp
<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
        <option value="">Select Value</option>
        @foreach($statuses as $status)
            <option value="{{ $status->id }}" {{ (old('status') == $status->id) ? 'selected' : '' }}>{{ $status->name }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="state" class="form-label">State</label>
    <select class="form-control @error('state') is-invalid @enderror" id="state" name="state">
        <option value="">Select state</option>
        <option value="1" {{ old('state') == '1' ? 'selected' : '' }}>Published</option>
        <option value="2" {{ old('state') == '2' ? 'selected' : '' }}>Unpublished</option>
    </select>
    @error('state')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- Number of Pages --}}
<div class="mb-3">
    <label for="pages" class="form-label">Number of Pages</label>
    <input type="number" class="form-control @error('pages') is-invalid @enderror" id="pages" name="pages" value="{{ old('pages') }}" placeholder="Enter number of pages">
    @error('pages')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Written By --}}
<div class="mb-3">
    <label for="written_by" class="form-label">Written By</label>
    <input type="text" class="form-control @error('written_by') is-invalid @enderror" id="written_by" name="written_by" value="{{ old('written_by') }}" placeholder="Enter author's name">
    @error('written_by')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Drawn By --}}
<div class="mb-3">
    <label for="drawn_by" class="form-label">Drawn By</label>
    <input type="text" class="form-control @error('drawn_by') is-invalid @enderror" id="drawn_by" name="drawn_by" value="{{ old('drawn_by') }}" placeholder="Enter illustrator's name">
    @error('drawn_by')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Country --}}
<div class="mb-3">
    <label for="country" class="form-label">Country</label>
    <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country') }}" placeholder="Enter country">
    @error('country')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Product Code --}}
<div class="mb-3">
    <label for="product_code" class="form-label">Product Code</label>
    <input type="text" class="form-control @error('product_code') is-invalid @enderror" id="product_code" name="product_code" value="{{ old('product_code') }}" placeholder="Enter product code">
    @error('product_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>




<div class="mb-3">
    <label for="opt1" class="form-label">Opt 1 (Price)</label>
    <input type="text" class="form-control @error('opt1') is-invalid @enderror" id="opt1" name="opt1" value="{{ old('opt1' , '5-10') }}" placeholder="Enter price">
    @error('opt1')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="opt2" class="form-label">Opt 2 (ISBN)</label>
    <input type="text" class="form-control @error('opt2') is-invalid @enderror" id="opt2" name="opt2" value="{{ old('opt2') }}" placeholder="Enter ISBN">
    @error('opt2')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="opt3" class="form-label">Opt 3 (Keywords)</label>
    <input type="text" class="form-control @error('opt3') is-invalid @enderror" id="opt3" name="opt3" value="{{ old('opt3') }}" placeholder="Enter keywords">
    @error('opt3')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>



{{-- Amazon Link --}}
<div class="mb-3">
    <label for="amazon_link" class="form-label">Amazon Link</label>
    <input type="url" class="form-control @error('amazon_link') is-invalid @enderror" id="amazon_link" name="amazon_link" value="{{ old('amazon_link') }}" placeholder="Enter Amazon URL">
    @error('amazon_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- eBay Link --}}
<div class="mb-3">
    <label for="ebay_link" class="form-label">eBay Link</label>
    <input type="url" class="form-control @error('ebay_link') is-invalid @enderror" id="ebay_link" name="ebay_link" value="{{ old('ebay_link') }}" placeholder="Enter eBay URL">
    @error('ebay_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Etsy Link --}}
<div class="mb-3">
    <label for="etsy_link" class="form-label">Etsy Link</label>
    <input type="url" class="form-control @error('etsy_link') is-invalid @enderror" id="etsy_link" name="etsy_link" value="{{ old('etsy_link') }}" placeholder="Enter Etsy URL">
    @error('etsy_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Mandarake Link --}}
<div class="mb-3">
    <label for="mandarake_link" class="form-label">Mandarake Link</label>
    <input type="url" class="form-control @error('mandarake_link') is-invalid @enderror" id="mandarake_link" name="mandarake_link" value="{{ old('mandarake_link') }}" placeholder="Enter Mandarake URL">
    @error('mandarake_link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<div class="mb-3">
    <label for="footer" class="form-label">Footer</label>
    <textarea class="form-control @error('footer') is-invalid @enderror" id="footer" name="footer" rows="3" placeholder="Enter footer content">{{ old('footer') }}</textarea>
    @error('footer')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
   
    {{-- Submit --}}
    <button type="submit" class="btn btn-primary">Submit</button>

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
        height: 250,
   
      });
    </script>
  @include('admin.layouts.footer')
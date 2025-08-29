@include('admin.layouts.header')

<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h6>@if($show) {{ $show->showTitle }} :: @endif {{ $archive->title }}</h6>
                <div class="mt-2">
                    <a href="{{ route('archive.detailPage', ['id' => $archive->id]) }}" target="_blank" class="btn btn-sm btn-outline-primary me-2" title="View Live">
                        <i class="fa-solid fa-earth-americas"></i> View Live
                    </a>
                    <button onclick="setClipboard(`{{ route('archive.detailPage', ['id' => $archive->id]) }}`)" class="btn btn-sm btn-outline-secondary" title="Copy Link">
                        <i class="fa-solid fa-copy"></i> Copy Link
                    </button>
                
                    <!-- <a href="{{ route('admin.addImages', $archive->id) }}" class="btn btn-sm btn-outline-info me-2">List Images</a> -->
                    <a href="{{ route('admin.edit', $archive->id) }}" class="btn btn-sm btn-outline-warning me-2">Edit Book</a>
                    <a href="{{ route('listing.getAllArchives', ['showId' => $archive->show]) }}" class="btn btn-sm btn-outline-success">Show Books</a>
                </div>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.updateSampleImages', $id) }}" enctype="multipart/form-data" id="sampleImageForm">
                @csrf

                {{-- Existing Images --}}
                @foreach($sampleImages as $index => $image)
                    <div class="card mb-4 existing-image-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Image #{{ $index + 1 }}</span>
                            <a href="{{ route('admin.deleteSampleImage', $image->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete this image?')">Delete</a>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label>Current Image:</label><br>
                                <img src="{{ asset('storage/images/' . $image->filename) }}" width="100">
                            </div>

                            <input type="hidden" name="images[{{ $index }}][id]" value="{{ $image->id }}">

                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" class="form-control" name="images[{{ $index }}][title]" value="{{ $image->title }}">
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <div class="form-control editable-div" contenteditable="true" data-target="desc-{{ $index }}" style="min-height: 100px;">{!! $image->desc !!}</div>
                                <input type="hidden" name="images[{{ $index }}][desc]" id="desc-{{ $index }}">
                            </div>

                            <div class="mb-3">
                                <label>Impressions</label>
                                <input type="number" class="form-control" name="images[{{ $index }}][impressions]" value="{{ $image->impressions }}">
                            </div>

                            <div class="mb-3">
                                <label>Date Added</label>
                                <input type="date" class="form-control" name="images[{{ $index }}][date_added]" value="{{ $image->date_added }}">
                            </div>

                            <div class="mb-3">
                                <label>Replace Image (optional)</label>
                                <input type="file" class="form-control" name="images[{{ $index }}][file]">
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Add New Images --}}
                <h4>Add New Sample Images (up to {{ $total_sample_images }})</h4>
                <div id="new-sample-images"></div>
                <button type="button" class="btn btn-secondary mb-3" id="add-image-btn">Add Image</button>

                <div>
                    <button type="submit" class="btn btn-primary">Save All</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Image Template --}}
<template id="image-template">
    <div class="card mb-4 new-image-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>New Image</span>
            <button type="button" class="btn btn-danger btn-sm remove-image-btn">Remove</button>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <label>Image</label>
                <input type="file" class="form-control" name="sampleImage[]">
            </div>
            <div class="mb-3">
                <label>Title</label>
                <input type="text" class="form-control" name="sample_title[]">
            </div>
            <div class="mb-3">
                <label>Description</label>
                <div class="form-control editable-div" contenteditable="true" data-target=""></div>
                <input type="hidden" name="sample_description[]" class="desc-hidden">
            </div>
            <div class="mb-3">
                <label>Impressions</label>
                <input type="number" class="form-control" name="sample_impression[]">
            </div>
            <div class="mb-3">
                <label>Date Added</label>
                <input type="date" class="form-control" name="sample_date[]">
            </div>
        </div>
    </div>
</template>

<script>
    setTimeout(()=>{
        existingImageCount = document.getElementsByClassName("existing-image-card").length;
        imageCount = document.getElementsByClassName("new-image-card").length + existingImageCount;
        console.log(imageCount);
    }, 2000)
    let imageCount = 0;
    const maxImages = "{{ $total_sample_images }}";

    document.getElementById('add-image-btn').addEventListener('click', function () {
        if (imageCount >= maxImages) {
            alert("You can only add up to {{ $total_sample_images }} images.");
            return;
        }

        const index = imageCount;
        const template = document.getElementById('image-template');
        const clone = template.content.cloneNode(true);

        const descDiv = clone.querySelector('.editable-div');
        const hiddenInput = clone.querySelector('.desc-hidden');

        descDiv.setAttribute('data-target', `new-desc-${index}`);
        hiddenInput.setAttribute('id', `new-desc-${index}`);

        document.getElementById('new-sample-images').appendChild(clone);
        imageCount++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-image-btn')) {
            e.target.closest('.new-image-card').remove();
            imageCount--;
        }
    });

    // On form submit, sync contenteditable -> hidden input
    document.getElementById('sampleImageForm').addEventListener('submit', function () {
        document.querySelectorAll('.editable-div').forEach(function (div) {
            const targetId = div.dataset.target;
            if (targetId) {
                const hiddenInput = document.getElementById(targetId);
                if (hiddenInput) {
                    hiddenInput.value = div.innerHTML.trim(); // or .textContent if plain text only
                }
            }
        });
    });
</script>

<script>
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(function() {
    // Show a temporary success message
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
    setTimeout(() => {
      btn.innerHTML = originalText;
    }, 1000);
  });
}
</script>

@include('admin.layouts.footer')

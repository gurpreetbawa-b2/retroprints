@include('admin.layouts.header')
<div class="container py-4">
    <h3>Edit Archive Status</h3>
    <form action="{{ route('archive-statuses.update', $archive_status) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Status Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $archive_status->name }}" required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Update Status</button>
        <a href="{{ route('archive-statuses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

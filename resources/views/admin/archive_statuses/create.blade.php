@include('admin.layouts.header')

<div class="container py-4">
    <h3>Add New Archive Status</h3>
    <form action="{{ route('archive-statuses.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Status Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Add Status</button>
        <a href="{{ route('archive-statuses.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
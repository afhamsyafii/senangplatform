<x-admin-layout>
<main id="main" class="main">

<div class="pagetitle">
    <h1>Videos - {{ $solution->name }}</h1>
</div>

<section class="section">
<div class="row">
<div class="col-lg-12">

<div class="card">
<div class="card-body">

<h5 class="card-title">Add Video</h5>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('videos.store',$solution->id) }}" method="POST" enctype="multipart/form-data">
@csrf

<input type="hidden" name="solution_id" value="{{ $solution->id }}">

<div class="row">

<div class="col-md-6 mb-3">
<label>Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
    <label>Category</label>
    
    <select name="category_id" class="form-control">
        <option value="">Select Category</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <small>
        <a href="/admin/video-category/">+ Add New Category</a>
    </small>
</div>


<div class="col-md-6 mb-3">
<label>Video Type</label>
<select name="video_type" class="form-control" id="videoType">
<option value="youtube">YouTube</option>
<option value="upload">Upload</option>
</select>
</div>

<div class="col-md-6 mb-3" id="videoUrlField">
<label>YouTube URL</label>
<input type="text" name="video_url" class="form-control">
</div>

<div class="col-md-6 mb-3 d-none" id="videoFileField">
<label>Upload Video</label>
<input type="file" name="video_file" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Thumbnail</label>
<input type="file" name="thumbnail" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option value="active">Active</option>
<option value="inactive">Inactive</option>
</select>
</div>

<div class="col-md-12 mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

</div>

<button class="btn btn-primary">Add Video</button>

</form>

<hr>

<h5 class="card-title">Video List</h5>

<table class="table table-bordered">

<thead>
<tr>
<th>Thumbnail</th>
<th>Title</th>
<th>Type</th>
<th>Status</th>
<th width="150">Action</th>
</tr>
</thead>

<tbody>

@foreach($videos as $video)

<tr>
<td>
    @if($video->thumbnail_path)
        <img src="{{ asset('storage/'.$video->thumbnail_path) }}"
             width="200"
             height="120"
             style="object-fit: cover; border-radius: 5px;">
    @else
        <img src="https://img.youtube.com/vi/{{ \Illuminate\Support\Str::afterLast($video->video_url, '=') }}/0.jpg"
            width="200"
             height="120">
    @endif
</td>

<td>
    {{ $video->title }} 
    @if($video->category)
    <span class="badge bg-primary">{{ $video->category->name }}</span>
@else
    <span class="badge bg-secondary">No Category</span>
@endif
</td>

<td>
<span class="badge bg-info">{{ $video->video_type }}</span>
</td>

<td>
<span class="badge bg-{{ $video->status == 'active' ? 'success':'secondary' }}">
{{ $video->status }}
</span>
</td>

<td>

<!-- EDIT BUTTON -->
<button class="btn btn-sm btn-primary"
data-bs-toggle="modal"
data-bs-target="#editModal{{ $video->id }}">
<i class="bi bi-pencil"></i>
</button>

<!-- DELETE -->
<form action="{{ route('videos.destroy',$video->id) }}"
method="POST" class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger"
onclick="return confirm('Delete this video?')">
<i class="bi bi-trash"></i>
</button>

</form>

</td>

</tr>

<!-- EDIT MODAL -->

<div class="modal fade" id="editModal{{ $video->id }}">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('videos.update', $video->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="modal-header">
        <h5>Edit Video</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <!-- TITLE -->
        <div class="mb-2">
            <label>Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ $video->title }}" required>
        </div>

        <!-- CATEGORY -->
        <div class="mb-2">
            <label>Category</label>
            <select name="category_id" class="form-control">
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ $video->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- VIDEO TYPE -->
        <div class="mb-2">
            <label>Video Type</label>
            <select name="video_type" class="form-control videoTypeEdit"
                    data-id="{{ $video->id }}">
                <option value="youtube" {{ $video->video_type=='youtube'?'selected':'' }}>YouTube</option>
                <option value="vimeo" {{ $video->video_type=='vimeo'?'selected':'' }}>Vimeo</option>
                <option value="upload" {{ $video->video_type=='upload'?'selected':'' }}>Upload</option>
            </select>
        </div>

        <!-- URL -->
        <div class="mb-2 videoUrlFieldEdit {{ $video->video_type != 'youtube' && $video->video_type != 'vimeo' ? 'd-none' : '' }}"
             id="videoUrlFieldEdit{{ $video->id }}">
            <label>Video URL</label>
            <input type="text" name="video_url"
                   value="{{ $video->video_url }}"
                   class="form-control">
        </div>

        <!-- FILE -->
        <div class="mb-2 videoFileFieldEdit {{ $video->video_type != 'upload' ? 'd-none' : '' }}"
             id="videoFileFieldEdit{{ $video->id }}">
            <label>Upload Video</label>
            <input type="file" name="video_file" class="form-control">
        </div>

        <!-- THUMBNAIL -->
        <div class="mb-2">
            <label>Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control">

            @if($video->thumbnail_path)
                <small class="text-muted">Current:</small><br>
                <img src="{{ asset('storage/'.$video->thumbnail_path) }}"
                     width="100" class="mt-1">
            @endif
        </div>

        <!-- STATUS -->
        <div class="mb-2">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $video->status=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ $video->status=='inactive'?'selected':'' }}>Inactive</option>
            </select>
        </div>

        <!-- DESCRIPTION -->
        <div class="mb-2">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $video->description }}</textarea>
        </div>

    </div>

    <div class="modal-footer">
        <button class="btn btn-primary">Update</button>
    </div>

</form>


</div>
</div>
</div>

@endforeach

</tbody>

</table>

</div>
</div>

</div>
</div>
</section>

</main>
</x-admin-layout>

<script>
document.querySelectorAll('.videoTypeEdit').forEach(select => {

    select.addEventListener('change', function() {

        let id = this.getAttribute('data-id');
        let type = this.value;

        let urlField = document.getElementById('videoUrlFieldEdit' + id);
        let fileField = document.getElementById('videoFileFieldEdit' + id);

        urlField.classList.toggle('d-none', !(type === 'youtube' || type === 'vimeo'));
        fileField.classList.toggle('d-none', type !== 'upload');

    });

});
</script>

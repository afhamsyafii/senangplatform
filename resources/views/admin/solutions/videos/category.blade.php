<x-admin-layout>
<main id="main" class="main">

<div class="pagetitle">
    <h1>Video Categories</h1>
</div>

<section class="section">
<div class="row">
<div class="col-lg-12">

<div class="card">
<div class="card-body">

<h5 class="card-title">Add Category</h5>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('video-category.store') }}" method="POST">
@csrf

<div class="row">

<div class="col-md-12 mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>



<div class="col-md-12 mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

</div>

<button class="btn btn-primary">Add Category</button>

</form>

<hr>

<h5 class="card-title">Category List</h5>

<table class="table table-bordered">

<thead>
<tr>
<th>Name</th>

<th width="150">Action</th>
</tr>
</thead>

<tbody>

@foreach($categories as $cat)

<tr>

<td>{{ $cat->name }}</td>


<td>

<!-- EDIT -->
<button class="btn btn-sm btn-primary"
data-bs-toggle="modal"
data-bs-target="#editModal{{ $cat->id }}">
<i class="bi bi-pencil"></i>
</button>

<!-- DELETE -->
<form action="{{ route('video-category.destroy',$cat->id) }}"
method="POST" class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger"
onclick="return confirm('Delete this category?')">
<i class="bi bi-trash"></i>
</button>

</form>

</td>

</tr>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal{{ $cat->id }}">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('video-category.update',$cat->id) }}" method="POST">
@csrf
@method('PUT')

<div class="modal-header">
<h5>Edit Category</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-2">
<label>Name</label>
<input type="text" name="name"
class="form-control"
value="{{ $cat->name }}">
@error('name')
                          <div class="error-txt">{{ $message }}</div>
                        @enderror
</div>

<div class="mb-2">
<label>Description</label>
<textarea name="description" class="form-control">{{ $cat->description }}</textarea>
@error('description')
                          <div class="error-txt">{{ $message }}</div>
                        @enderror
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
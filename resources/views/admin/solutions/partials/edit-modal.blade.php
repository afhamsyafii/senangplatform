<div class="modal fade" id="editModal{{ $solution->id }}">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form method="POST"
action="{{ route('solutions.update',$solution->id) }}"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="modal-header">
<h5>Edit Solution</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text"
name="name"
class="form-control"
value="{{ $solution->name }}">
</div>

<div class="col-md-6 mb-3">
<label>Category</label>
<input type="text"
name="category"
class="form-control"
value="{{ $solution->category }}">
</div>

<div class="col-md-12 mb-3">
<label>Overview</label>
<textarea name="overview" class="form-control">
{{ $solution->overview }}
</textarea>
</div>

<div class="col-md-6 mb-3">
<label>Status</label>
<select name="status" class="form-control">

<option value="active"
{{ $solution->status == 'active' ? 'selected':'' }}>
Active
</option>

<option value="inactive"
{{ $solution->status == 'inactive' ? 'selected':'' }}>
Inactive
</option>

</select>
</div>

<div class="col-md-6 mb-3">
<label>Logo</label>
<input type="file" name="logo_path" class="form-control">
</div>

</div>

</div>

<div class="modal-footer">
<button class="btn btn-primary">Update</button>
</div>

</form>

</div>
</div>
</div>
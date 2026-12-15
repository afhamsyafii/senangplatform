<x-admin-layout>
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Solution Features</h1>
        </div>

        <section class="section">
            <div class="row">

                <div class="col-lg-12">

                    <!-- CREATE FEATURE -->

                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <h5 class="card-title m-0">Create Feature</h5>

                                <a href="{{ route('solutions.index') }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a>

                            </div>

                            <form action="{{ route('feature.store',$solution->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Feature Name</label>
                                        <input type="text" name="feature_name" class="form-control" placeholder="AI Automation / Analytics">
                                        @error('feature_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">Status</label>

                                        <select name="status" class="form-select">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        </select>

                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Icon (in text)</label>
                                        <input type="text" name="icon_text" class="form-control" placeholder="bi bi-bold / fas fa-bold">
                                        @error('icon_path')
                                        <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="file" name="icon_path" class="form-control">
                                        @error('icon_path')
                                        <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Feature Description</label>

                                    <textarea name="feature_description"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Describe this feature..."></textarea>
                                    @error('feature_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                    @enderror

                                </div>

                                <button class="btn btn-primary" type="submit">
                                    Create Feature
                                </button>

                            </form>

                        </div>
                    </div>

                </div>


                <!-- FEATURE LIST -->

                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title">Existing Features</h5>

                        <div class="row g-4">

                            @foreach($features as $feature)

                            <div class="col-lg-4 col-sm-6">

                                <div class="card h-90 shadow-sm position-relative">

                                    @if($feature->status == 'active')
                                        <span class="badge bg-success position-absolute top-0 end-0 m-3">
                                            Active
                                        </span>
                                    @endif

                                    <div class="card-body text-center">


                                        @if(!empty($feature->icon_text))
                                            <!-- TEXT ICON (Priority) -->
                                            <i class="{{ $feature->icon_text }} icon-i"></i>
                                        @elseif(!empty($feature->icon_path))
                                            <!-- IMAGE ICON (Fallback) -->
                                            <img src="{{ \App\Support\Destination::image($feature->icon_path) ?? '/favicon.ico' }}" alt="{{ $feature->feature_name }}" class="icon-img ">
                                        @endif

                                        <h4 class="fw-bold">
                                            {{ $feature->feature_name }}
                                        </h4>

                                        @if($feature->feature_description)

                                            <p class="text-muted small">
                                                {{ $feature->feature_description }}
                                            </p>

                                        @endif

                                        <div class="mt-2">

                                            @if($feature->status == 'active')
                                            <span class="badge bg-primary">Active</span>
                                            @else
                                            <span class="badge bg-secondary">Inactive</span>
                                            @endif

                                        </div>

                                    </div>


                                    <div class="card-footer bg-white border-0 text-center">

                                        <button
                                        class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editFeatureModal{{ $feature->id }}">
                                        Edit
                                        </button>

                                        <form
                                        action="{{ route('feature.destroy',[$solution->id,$feature->id]) }}"
                                        method="POST"
                                        style="display:inline-block">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this feature?')">
                                            Delete
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>


                            <!-- EDIT MODAL -->

                            <div class="modal fade" id="editFeatureModal{{ $feature->id }}" tabindex="-1">

                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <form
                                        action="{{ route('feature.update',[$solution->id,$feature->id]) }}"
                                        method="POST"
                                        enctype="multipart/form-data">

                                        @csrf
                                        @method('PUT')

                                            <div class="modal-header">

                                                <h5 class="modal-title">
                                                    Edit {{ $feature->feature_name }}
                                                </h5>

                                                <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal"></button>

                                            </div>


                                            <div class="modal-body">

                                                <div class="row">

                                                    <div class="col-md-6 mb-3">

                                                        <label class="form-label">Feature Name</label>

                                                        <input
                                                        type="text"
                                                        name="feature_name"
                                                        class="form-control"
                                                        value="{{ $feature->feature_name }}">

                                                    </div>

                                                    <div class="col-md-6 mb-3">

                                                        <label>Status</label>

                                                        <select name="status" class="form-select mt-2">

                                                            <option value="active"
                                                            {{ $feature->status=='active'?'selected':'' }}>
                                                            Active
                                                            </option>

                                                            <option value="inactive"
                                                            {{ $feature->status=='inactive'?'selected':'' }}>
                                                            Inactive
                                                            </option>

                                                        </select>

                                                    </div>

                                                </div>

                                                <div class="row">

                                                    <div class="col-md-6 mb-3">

                                                        <label class="form-label">Icon (in text)</label>

                                                        <input
                                                        type="text"
                                                        name="icon_text"
                                                        class="form-control"
                                                        value="{{ $feature->icon_text }}">

                                                    </div>

                                                    <div class="col-md-6 mb-3">

                                                        <label class="form-label">Icon</label>

                                                        <input
                                                        type="file"
                                                        name="icon_path"
                                                        class="form-control">

                                                    </div>

                                                </div>

                                                <div class="mb-3">

                                                    <label class="form-label">
                                                    Feature Description
                                                    </label>

                                                    <textarea
                                                    name="feature_description"
                                                    class="form-control"
                                                    rows="3">{{ $feature->feature_description }}</textarea>

                                                </div>

                                            </div>


                                            <div class="modal-footer">

                                                <button
                                                type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                                Cancel
                                                </button>

                                                <button class="btn btn-primary">
                                                Save Changes
                                                </button>

                                            </div>

                                        </form>

                                    </div>
                                </div>

                            </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>
        </section>

    </main>
</x-admin-layout>
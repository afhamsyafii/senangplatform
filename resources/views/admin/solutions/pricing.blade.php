<x-admin-layout>
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Pricing Plans</h1>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <!-- CREATE PRICING PLAN -->

                    <div class="card">
                        <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title m-0">Create Pricing</h5>

                            <a href="{{ route('solutions.index') }}" class="btn btn-light btn-sm">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('pricing.store',$solution->id) }}" method="POST">
                        @csrf

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Plan Name</label>
                                    <input type="text" name="plan_name" class="form-control" placeholder="Starter / Pro / Enterprise">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Monthly Price</label>
                                    <input type="number" step="0.01" name="monthly_price" class="form-control" placeholder="49">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Yearly Price</label>
                                    <input type="number" step="0.01" name="yearly_price" class="form-control" placeholder="499">
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">CTA Text</label>
                                    <input type="text" name="cta_text" class="form-control" placeholder="Start Free Trial / Get Started">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">CTA URL</label>
                                    <input type="text" name="cta_url" class="form-control" placeholder="www.example.com">
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>

                                    <select name="status" class="form-select">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="is_popular" value="1">
                                        <label class="form-check-label">
                                            Mark as Popular Plan
                                        </label>
                                    </div>

                                </div>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Plan Features</label>

                                <div id="createFeaturesWrapper">
                                    <input type="text" name="features[]" class="form-control mb-2" placeholder="Feature 1">
                                    <input type="text" name="features[]" class="form-control mb-2" placeholder="Feature 1">
                                </div>

                                <button type="button" class="btn btn-sm btn-success mt-2" id="addCreateFeature">+ Add Feature</button>
                            </div>

                            <button class="btn btn-primary">Create Pricing Plan</button>

                        </form>

                    </div>
                </div>


                <!-- PRICING LIST -->

                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title">Existing Pricing Plans</h5>

                        <div class="row g-4">

                            @foreach($pricing as $plan)

                            <div class="col-lg-4">

                                <div class="card h-100 shadow-sm position-relative">

                                    @if($plan->is_popular)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-3">
                                            Most Popular
                                        </span>
                                    @endif

                                    <div class="card-body">

                                        <h4 class="fw-bold">{{ $plan->plan_name }}</h4>

                                        @if($plan->monthly_price)
                                            <h3 class="text-primary">
                                                RM {{ number_format($plan->monthly_price,2) }}
                                                <small class="text-muted fs-6">/month</small>
                                            </h3>
                                        @endif

                                        @if($plan->yearly_price)
                                            <div class="text-muted">
                                                RM {{ number_format($plan->yearly_price,2) }} / year
                                            </div>
                                        @endif

                                        <hr>

                                        @if($plan->features)
                                            <ul class="list-unstyled">

                                                @foreach($plan->features as $feature)
                                                <li>✔ {{ $feature }}</li>
                                                @endforeach

                                            </ul>
                                        @endif

                                        <div class="mt-3">

                                            @if($plan->status == 'active')
                                                <span class="badge bg-primary">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif

                                        </div>

                                    </div>

                                    <div class="card-footer bg-white border-0">

                                    <button 
                                        class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPlanModal{{ $plan->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('pricing.destroy',[$solution->id,$plan->id]) }}"
                                        method="POST"
                                        style="display:inline-block">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this plan?')">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>


                        <!-- EDIT MODAL -->

                        <div class="modal fade" id="editPlanModal{{ $plan->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">

                                    <form action="{{ route('pricing.update',[$solution->id,$plan->id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit {{ $plan->plan_name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="row">

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Plan Name</label>
                                                    <input type="text" name="plan_name" class="form-control"
                                                    value="{{ $plan->plan_name }}">
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Monthly Price</label>
                                                    <input type="number" step="0.01" name="monthly_price"
                                                    class="form-control"
                                                    value="{{ $plan->monthly_price }}">
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Yearly Price</label>
                                                    <input type="number" step="0.01" name="yearly_price"
                                                    class="form-control"
                                                    value="{{ $plan->yearly_price }}">
                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">CTA Text</label>
                                                    <input type="text" name="cta_text"
                                                    class="form-control"
                                                    value="{{ $plan->cta_text }}">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">CTA URL</label>
                                                    <input type="text" name="cta_url"
                                                    class="form-control"
                                                    value="{{ $plan->cta_url }}">
                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label>Status</label>

                                                    <select name="status" class="form-select">
                                                    <option value="active" {{ $plan->status=='active'?'selected':'' }}>Active</option>
                                                    <option value="inactive" {{ $plan->status=='inactive'?'selected':'' }}>Inactive</option>
                                                    </select>

                                                </div>

                                                <div class="col-md-6 mb-3">

                                                    <div class="form-check mt-4">
                                                        <input class="form-check-input" type="checkbox" name="is_popular" value="1" {{ $plan->is_popular ? 'checked':'' }}>

                                                        <label class="form-check-label">
                                                            Popular Plan
                                                        </label>
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Plan Features</label>

                                                <div class="editFeaturesWrapper">
                                                    @foreach($plan->features ?? [] as $feature)
                                                        <input type="text" name="features[]" class="form-control mb-2" value="{{ $feature }}">
                                                    @endforeach
                                                    <input type="text" name="features[]" class="form-control mb-2">
                                                </div>

                                                <button type="button" class="btn btn-sm btn-success mt-2 addEditFeatureBtn">+ Add Feature</button>
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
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
        </section>
    </main>
</x-admin-layout>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Create form "Add Feature"
    document.getElementById('addCreateFeature').addEventListener('click', function() {
        const wrapper = document.getElementById('createFeaturesWrapper');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'features[]';
        input.className = 'form-control mb-2';
        wrapper.appendChild(input);
    });

    // Edit form "Add Feature" (multiple modals)
    document.querySelectorAll('.addEditFeatureBtn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const wrapper = btn.previousElementSibling; // The div.editFeaturesWrapper
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'features[]';
            input.className = 'form-control mb-2';
            wrapper.appendChild(input);
        });
    });
});
</script>
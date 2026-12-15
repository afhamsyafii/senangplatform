<x-admin-layout>
  <x-form-content>
    <main id="main" class="main">

      <div class="pagetitle">
        <h1>Solutions</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Create Solution</li>
          </ol>
        </nav>
      </div>

      <section class="section">

        <div class="card">
          <div class="card-body">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title m-0">Create Solution</h5>

                <a href="{{ route('solutions.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <form action="{{ route('solutions.store') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">

                <!-- LEFT COLUMN -->
                <div class="col-lg-7">

                  <!-- BASIC INFORMATION -->
                  <div class="mb-4">

                    <h6 class="fw-bold mb-3">Basic Information</h6>

                    <div class="mb-3">
                      <label class="form-label">Solution Name</label>
                      <input type="text" name="name" class="form-control" placeholder="Example: Senang Akaun">
                    </div>

                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" placeholder="senang-akaun">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" placeholder="Accounting Software">
                      </div>

                    </div>

                  </div>


                  <!-- DESCRIPTION -->
                  <div class="mb-4">
                    <h6 class="fw-bold mb-3">Description</h6>
                    <textarea name="overview" class="form-control" rows="5" placeholder="Brief description about the solution"></textarea>
                  </div>

                  <!-- BADGES -->
                  <div class="mb-4">
                    <h6 class="fw-bold mb-3">Solution Badges</h6>

                    <div class="row">

                      <div class="col-md-4 mb-2">
                        <input type="text" name="badges[]" class="form-control" placeholder="Badge 1">
                      </div>

                      <div class="col-md-4 mb-2">
                        <input type="text" name="badges[]" class="form-control" placeholder="Badge 2">
                      </div>

                      <div class="col-md-4 mb-2">
                        <input type="text" name="badges[]" class="form-control" placeholder="Badge 3">
                      </div>

                    </div>

                    <small class="text-muted">Optional labels like "AI Powered", "Cloud Based"</small>

                  </div>

                </div>



                <!-- RIGHT COLUMN -->
                <div class="col-lg-5">

                  <!-- BRANDING -->
                  <div class="card mb-4">
                    <div class="card-body">

                      <h6 class="fw-bold mb-3">Branding</h6>

                      <div class="mb-3">
                        <label class="form-label">Theme Color</label>
                        <input type="color" name="theme_color" class="form-control form-control-color">
                      </div>

                      <div class="mb-3">
                        <label class="form-label">Solution Logo</label>
                        <input type="file" name="logo_path" class="form-control">
                      </div>

                    </div>
                  </div>


                  <!-- LINKS -->
                  <div class="card mb-4">
                    <div class="card-body">

                      <h6 class="fw-bold mb-3">Solution Link</h6>

                      <div class="mb-2">
                        <label class="form-label">Solution URL</label>
                        <input type="url" name="solution_url" class="form-control" placeholder="https://example.com">
                      </div>

                    </div>
                  </div>


                  <!-- STATUS -->
                  <div class="card">
                    <div class="card-body">

                      <h6 class="fw-bold mb-3">Status</h6>

                      <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="status" value="active" checked>
                        <label class="form-check-label">Active</label>
                      </div>

                      <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="status" value="inactive">
                        <label class="form-check-label">Inactive</label>
                      </div>

                      
 
                    </div>
                  </div>

                </div>

                <div class="col-lg-12">
                  <div class="card mb-4">
                    <div class="card-body">
                      <h6 class="fw-bold mb-3">Solution Content</h6>
                      <label for="solution_content" class="form-label">Content</label>
                      <textarea id="content" name="solution_content" class="form-control" required>{{ (string) \App\Support\EditorialHtml::render(old('solution_content')) }}</textarea>
                    </div>
                  </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                  <i class="bi bi-save"></i> Save Solution
                </button>

              </div>

            </form>

          </div>
        </div>

      </section>

    </main>
  </x-form-content>
</x-admin-layout>
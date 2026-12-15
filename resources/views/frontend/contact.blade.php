<x-page-layout title="Contact Us" :links="[['label' => 'Contact Us']]">

  @php
    $company = \App\Models\CompanyDetail::firstOrNew();
  @endphp

    <section id="contact" class="contact-section">


      <div class="container">

        <div class="contact-flex">

          <div class="contact-left" >
            <div class="info-panel">
              <div class="panel-header">
                <span class="section-badge">
                  <i class="bi bi-chat-dots-fill"></i>
                  Get In Touch
                </span>
                <h3>Let's Bring Your Vision to Life</h3>
              </div>

              <div class="contact-methods">
                <div class="method-item">
                  <div class="method-icon">
                    <i class="bi bi-envelope-paper-fill"></i>
                  </div>
                  <div class="method-details">
                    <span class="method-label">Email Us</span>
                    <span>{{ $company->email }}</span>
                  </div>
                </div>

                <div class="method-item">
                  <div class="method-icon">
                    <i class="bi bi-headset"></i>
                  </div>
                  <div class="method-details">
                    <span class="method-label">Call Us</span>
                    <span>{{ $company->phone }}</span>
                  </div>
                </div>

                <div class="method-item">
                  <div class="method-icon">
                    <i class="bi bi-pin-map-fill"></i>
                  </div>
                  <div class="method-details">
                    <span class="method-label">Visit Us</span>
                    <span>{{ $company->address }}</span>
                  </div>
                </div>
              </div>

              <div class="stats-strip">
                <div class="stat-item">
                  <span class="stat-number">98%</span>
                  <span class="stat-text">Satisfaction</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number">24/7</span>
                  <span class="stat-text">Support</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number">3.2k</span>
                  <span class="stat-text">Projects</span>
                </div>
              </div>

              <div class="social-connect">
                <span>Follow Us</span>
                <div class="social-icons">
                  <a @if($link = \App\Support\Destination::link($company->facebook)) href="{{ $link }}" @endif aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                  <a @if($link = \App\Support\Destination::link($company->tiktok)) href="{{ $link }}" @endif aria-label="Tiktok"><i class="bi bi-tiktok"></i></a>
                  <a @if($link = \App\Support\Destination::link($company->instagram)) href="{{ $link }}" @endif aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                  <a @if($link = \App\Support\Destination::link($company->youtube)) href="{{ $link }}" @endif aria-label="Youtube"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Info Panel -->

          <div class="contact-right" >
            <div class="form-card">
              <div class="form-card-header">
                <div class="header-icon">
                  <i class="bi bi-send-fill"></i>
                </div>
                <div class="header-text">
                  <h4>Send Us a Message</h4>
                  <p>Fill out the form and our team will respond within 24 hours.</p>
                </div>
              </div>

              <form action="{{ route('contact.store') }}" method="post" class="php-email-form">
                @csrf
                @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
                @if(session('notice'))<p role="status">{{ session('notice') }}</p>@endif
                <div class="form-grid">

  <!-- NAME -->
  <div class="input-group-custom">
    <label for="full_name">Your Name</label>
    <div class="input-wrapper">
      <i class="bi bi-person"></i>
      <input type="text" id="full_name" name="full_name" placeholder="John Doe" value="{{ old('full_name') }}" required>
    </div>
  </div>

  <!-- EMAIL -->
  <div class="input-group-custom">
    <label for="email">Email Address</label>
    <div class="input-wrapper">
      <i class="bi bi-envelope"></i>
      <input type="email" id="email" name="email" placeholder="john@example.com" value="{{ old('email') }}" required>
    </div>
  </div>

  <!-- PHONE -->
  <div class="input-group-custom">
    <label for="phone">Phone Number</label>
    <div class="input-wrapper">
      <i class="bi bi-telephone"></i>
      <input type="text" id="phone" name="phone" placeholder="Enter your phone number" value="{{ old('phone') }}" required>
    </div>
  </div>

  <!-- SUBJECT -->
  <div class="input-group-custom">
    <label for="subject">Subject</label>
    <div class="input-wrapper">
      <i class="bi bi-chat-square-text"></i>
      <input type="text" id="subject" name="subject" placeholder="How can we help?" value="{{ old('subject') }}" required>
    </div>
  </div>

  <!-- MESSAGE (FULL WIDTH) -->
  <div class="input-group-custom full-width">
    <label for="message">Your Message</label>
    <div class="input-wrapper textarea-wrapper">
      <i class="bi bi-pencil-square"></i>
      <textarea id="message" name="message" rows="5" placeholder="Tell us about your project..." required>{{ old('message') }}</textarea>
    </div>
  </div>

</div>

                <div class="form-actions">
                  <div class="g-recaptcha mb-3" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                  @error('captcha')
                    <div class="text-danger mt-2">
                      {{ $message }}
                    </div>
                  @enderror

                  <button type="submit" class="btn-submit">
                    <span>Send Message</span>
                    <i class="bi bi-arrow-right-circle-fill"></i>
                  </button>

                  @if (session('success'))
                    <div class="alert alert-success mt-3 text-align-center">{{ session('success') }}</div>
                  @endif

                  <div class="secure-note">
                    <i class="bi bi-lock-fill"></i>
                    <span>Please do not include passwords or sensitive information.</span>
                  </div>
                </div>
              </form>
            </div>
          </div><!-- End Form Card -->

        </div>


      </div>

    </section><!-- /Contact Section -->

    @if(config('services.recaptcha.site_key') && config('services.recaptcha.secret_key'))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    @if(in_array($company->map_embed, config('platform.map_links'), true) && \App\Support\Destination::link($company->map_embed))
        <iframe title="Location" sandbox src="{{ $company->map_embed }}"></iframe>
    @endif
</x-page-layout>
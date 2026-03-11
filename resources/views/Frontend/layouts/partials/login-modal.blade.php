<!-- ===================== LOGIN MODAL ===================== -->
<div class="modal fade login-modal mobilemenu" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content login-modal-content">

      <button type="button" class="login-close" data-bs-dismiss="modal" aria-label="Close">
        <i class="bi bi-x-lg"></i>
      </button>

      <div class="login-grid">
        <!-- LEFT (Visual) -->
        <div class="login-visual">
          <div class="login-brand">
            <div class="login-logo">
              <img src="{{ asset('logo/images (3).png') }}" alt="Logo">
            </div>
            <div>
              <div class="login-brand-title">Hotel Sadman</div>
              <div class="login-brand-sub">Backend Management</div>
            </div>
          </div>

          <div class="login-hero">
            <h2>Welcome To Hotel Sadman</h2>
            <p>Sign in to manage patients, appointments, reports and staff securely.</p>
          </div>

          <div class="login-foot">© {{ date('Y') }} Hotel Sadman</div>
        </div>

        <!-- RIGHT (Your Laravel Login Form) -->
        <div class="login-panel">
          <div class="login-card">
            <h3>Login</h3>
            <p>Please sign-in to your account and start the adventure</p>

            <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
              @csrf

              <div class="l-field">
                <label for="email">Email</label>
                <input
                  type="email"
                  class="l-input @error('email') is-invalid @enderror"
                  id="email"
                  name="email"
                  value="{{ old('email') }}"
                  placeholder="Enter your email"
                  autofocus
                  required
                />
                @error('email')
                  <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                @enderror
              </div>

              <div class="l-field">
                <div class="l-row">
                  <label for="password">Password</label>
                  <a class="l-link" href="{{ route('password.request') }}">
                    Forgot Password?
                  </a>
                </div>

                <input
                  type="password"
                  class="l-input @error('password') is-invalid @enderror"
                  id="password"
                  name="password"
                  placeholder="••••••••"
                  required
                />

                @error('password')
                  <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                @enderror
              </div>

              <button class="l-btn" type="submit">Sign In</button>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<!-- ===================== /LOGIN MODAL ===================== -->


@push('scripts')
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const hasLoginErrors = {{ ($errors->has('email') || $errors->has('password')) ? 'true' : 'false' }};
    if (hasLoginErrors && window.bootstrap) {
      const el = document.getElementById('loginModal');
      if (el) new bootstrap.Modal(el).show();
    }
  });
</script>
@endpush

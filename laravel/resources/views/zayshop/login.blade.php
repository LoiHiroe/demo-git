@extends('layouts.app')

@section('title', 'Login - Zay Shop')

@section('content')
<div class="login-wrapper" style="min-height: 100vh; display: flex; align-items: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <!-- Login Card -->
        <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
          <!-- Card Header -->
          <div class="card-header bg-success text-white text-center py-4">
            <h3 class="mb-1">
              <i class="bi bi-lock-fill"></i> Sign In to Your Account
            </h3>
            <p class="text-light mb-0 small">Enter your email or username to continue</p>
          </div>

          <!-- Card Body -->
          <div class="card-body p-4">
            <!-- Error Alert -->
            <div id="loginAlert" class="alert alert-danger alert-dismissible fade" style="display: none;">
              <button type="button" class="btn-close" onclick="closeAlert()"></button>
              <i class="bi bi-exclamation-circle"></i>
              <span id="alertMessage"></span>
            </div>

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="/login" novalidate>
              @csrf

              <!-- Email/Username Field -->
              <div class="mb-3">
                <label for="login-field" class="form-label fw-bold">
                  <i class="bi bi-person-circle"></i> Email or Username
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="bi bi-at text-success" id="fieldIcon"></i>
                  </span>
                  <input 
                    type="text" 
                    class="form-control form-control-lg border-0 ps-0" 
                    id="login-field" 
                    name="email"
                    placeholder="your@email.com or username"
                    autocomplete="username"
                    required
                  >
                  <span class="input-group-text bg-light border-0 validationIcon" style="display: none;">
                    <i class="bi bi-check-circle text-success"></i>
                  </span>
                </div>
                <small class="d-block mt-1 text-muted" id="fieldHint">
                  Use your email address or username
                </small>
                <small class="d-block text-danger" id="field-error" style="display: none;"></small>
              </div>

              <!-- Password Field -->
              <div class="mb-3">
                <label for="login-password" class="form-label fw-bold">
                  <i class="bi bi-key-fill"></i> Password
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="bi bi-lock text-success"></i>
                  </span>
                  <input 
                    type="password" 
                    class="form-control form-control-lg border-0 ps-0" 
                    id="login-password" 
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                  >
                  <button type="button" class="btn btn-light border-0" id="togglePassword">
                    <i class="bi bi-eye-fill text-muted"></i>
                  </button>
                </div>
                <small class="d-block text-danger" id="password-error" style="display: none;"></small>
                <div class="d-flex align-items-center mt-2">
                  <div class="password-strength" id="passwordStrength">
                    <div class="strength-bar"></div>
                  </div>
                  <small class="text-muted ms-2" id="strengthText">No password</small>
                </div>
              </div>

              <!-- Remember Me & Forgot Password -->
              <div class="row align-items-center mb-4">
                <div class="col">
                  <div class="form-check">
                    <input 
                      class="form-check-input" 
                      type="checkbox" 
                      id="rememberMe" 
                      name="remember"
                    >
                    <label class="form-check-label small" for="rememberMe">
                      Remember me on this device
                    </label>
                  </div>
                </div>
                <div class="col text-end">
                  <a href="#" class="text-decoration-none small text-success fw-bold">
                    Forgot password?
                  </a>
                </div>
              </div>

              <!-- Submit Button -->
              <button 
                type="submit" 
                class="btn btn-success btn-lg w-100 fw-bold mb-3"
                id="submitBtn"
              >
                <i class="bi bi-box-arrow-in-right"></i> Sign In
              </button>

              <!-- Login with Social (Optional) -->
              <div class="d-flex gap-2 mb-3">
                <button type="button" class="btn btn-outline-secondary flex-grow-1" disabled title="Coming soon">
                  <i class="fab fa-google"></i> Google
                </button>
                <button type="button" class="btn btn-outline-secondary flex-grow-1" disabled title="Coming soon">
                  <i class="fab fa-facebook"></i> Facebook
                </button>
              </div>
            </form>

            <!-- Divider -->
            <hr class="my-3">

            <!-- Register Link -->
            <p class="text-center text-muted mb-0">
              Don't have an account? 
              <a href="#" class="text-success fw-bold text-decoration-none" onclick="openRegisterModal()">
                Register now
              </a>
            </p>

            <!-- Back to Shop -->
            <p class="text-center mt-3">
              <a href="/" class="text-muted text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Back to Shop
              </a>
            </p>
          </div>
        </div>

        <!-- Trust Badges -->
        <div class="row text-center mt-4 text-white small">
          <div class="col-6">
            <i class="bi bi-shield-check"></i> <br> Secure & Encrypted
          </div>
          <div class="col-6">
            <i class="bi bi-lightning-charge"></i> <br> Fast Loading
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.login-wrapper {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  position: relative;
}

.login-wrapper::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="%23667eea"/><rect width="100" height="100" fill="url(%23grid)"/></svg>');
  opacity: 0.5;
  pointer-events: none;
}

.card {
  position: relative;
  z-index: 1;
  backdrop-filter: blur(10px);
}

.form-control-lg {
  height: 48px;
  font-size: 15px;
  border: 1px solid #e0e0e0;
  transition: all 0.3s ease;
}

.form-control-lg:focus {
  border-color: #28a745;
  box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.15);
}

.input-group-text {
  border-right: none !important;
}

.input-group .form-control {
  border-left: none !important;
}

.input-group .btn {
  border-left: none !important;
}

.validationIcon {
  animation: slideIn 0.3s ease;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(10px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Password Strength Indicator */
.password-strength {
  height: 4px;
  background-color: #e9ecef;
  border-radius: 2px;
  overflow: hidden;
  flex-grow: 1;
}

.password-strength .strength-bar {
  height: 100%;
  width: 0%;
  border-radius: 2px;
  transition: all 0.3s ease;
  background: linear-gradient(90deg, #dc3545 0%, #ffc107 50%, #28a745 100%);
}

.btn-success {
  background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
  border: none;
  transition: all 0.3s ease;
}

.btn-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
}

.btn-success:active {
  transform: translateY(0);
}

/* Loading State */
.btn-success[disabled] {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-success .spinner-border {
  width: 18px;
  height: 18px;
  margin-right: 8px;
}

/* Alert animations */
.alert {
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>

<script>
const loginForm = document.getElementById('loginForm');
const loginField = document.getElementById('login-field');
const passwordField = document.getElementById('login-password');
const togglePasswordBtn = document.getElementById('togglePassword');
const fieldIcon = document.getElementById('fieldIcon');
const fieldHint = document.getElementById('fieldHint');
const submitBtn = document.getElementById('submitBtn');
const fieldError = document.getElementById('field-error');
const passwordError = document.getElementById('password-error');
const passwordStrength = document.getElementById('passwordStrength').querySelector('.strength-bar');
const strengthText = document.getElementById('strengthText');

// Toggle Password Visibility
togglePasswordBtn.addEventListener('click', function() {
  const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
  passwordField.setAttribute('type', type);
  this.querySelector('i').classList.toggle('bi-eye-fill');
  this.querySelector('i').classList.toggle('bi-eye-slash-fill');
});

// Smart Field Detection (Email vs Username)
loginField.addEventListener('input', function() {
  const value = this.value.trim();
  const isEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
  const isUsername = /^[a-zA-Z0-9._-]{3,}$/.test(value);

  // Update Icon
  if (isEmail) {
    fieldIcon.classList.replace('bi-at', 'bi-envelope');
    fieldHint.textContent = '✓ Valid email address';
    fieldHint.classList.remove('text-muted');
    fieldHint.classList.add('text-success', 'small');
  } else if (isUsername) {
    fieldIcon.classList.replace('bi-envelope', 'bi-at');
    fieldHint.textContent = '✓ Valid username';
    fieldHint.classList.remove('text-muted');
    fieldHint.classList.add('text-success', 'small');
  } else if (value.length > 0) {
    fieldIcon.classList.add('bi-exclamation-triangle');
    fieldHint.textContent = '⚠ Enter email or username (3+ characters)';
    fieldHint.classList.add('text-warning');
    fieldHint.classList.remove('text-success', 'text-muted');
  } else {
    fieldIcon.classList.replace('bi-envelope', 'bi-at');
    fieldHint.textContent = 'Use your email address or username';
    fieldHint.classList.remove('text-success', 'text-warning');
    fieldHint.classList.add('text-muted');
  }

  fieldError.style.display = 'none';
});

// Password Strength Indicator
passwordField.addEventListener('input', function() {
  const password = this.value;
  let strength = 0;

  if (password.length >= 8) strength += 25;
  if (password.length >= 12) strength += 25;
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
  if (/[0-9]/.test(password) && /[!@#$%^&*]/.test(password)) strength += 25;

  passwordStrength.style.width = strength + '%';

  if (strength === 0) {
    strengthText.textContent = 'No password';
    strengthText.classList.remove('text-success', 'text-warning', 'text-danger');
  } else if (strength < 50) {
    strengthText.textContent = 'Weak password';
    strengthText.classList.add('text-danger');
  } else if (strength < 75) {
    strengthText.textContent = 'Fair password';
    strengthText.classList.remove('text-danger', 'text-success');
    strengthText.classList.add('text-warning');
  } else {
    strengthText.textContent = 'Strong password';
    strengthText.classList.remove('text-danger', 'text-warning');
    strengthText.classList.add('text-success');
  }

  passwordError.style.display = 'none';
});

// Form Submission
loginForm.addEventListener('submit', function(e) {
  e.preventDefault();

  // Validation
  const loginValue = loginField.value.trim();
  const passwordValue = passwordField.value;

  if (!loginValue) {
    showError('field-error', 'Please enter your email or username');
    return;
  }

  if (!passwordValue) {
    showError('password-error', 'Please enter your password');
    return;
  }

  // Submit
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing in...';

  fetch('/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      email: loginValue,
      password: passwordValue,
      remember: document.getElementById('rememberMe').checked
    })
  })
  .then(response => {
    if (response.ok) {
      return response.json();
    }
    return response.json().then(data => Promise.reject(data));
  })
  .then(data => {
    if (data.success) {
      showToast('Login successful! Redirecting...', 'success');
      setTimeout(() => {
        window.location.href = data.redirect || '/';
      }, 1500);
    } else if (data.redirect) {
      window.location.href = data.redirect;
    }
  })
  .catch(error => {
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Sign In';

    if (error.errors) {
      if (error.errors.email) {
        showError('field-error', error.errors.email[0]);
      }
      if (error.errors.password) {
        showError('password-error', error.errors.password[0]);
      }
    }
    if (error.message) {
      showToast(error.message, 'error');
    }
  });
});

function showError(elementId, message) {
  const element = document.getElementById(elementId);
  element.textContent = '✗ ' + message;
  element.style.display = 'block';
}

function closeAlert() {
  document.getElementById('loginAlert').style.display = 'none';
}

function openRegisterModal() {
  var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
  registerModal.show();
}

// Toast Notifications
function showToast(message, type = 'info') {
  const alertElement = document.getElementById('loginAlert');
  const alertMessage = document.getElementById('alertMessage');
  
  alertElement.className = 'alert alert-' + (type === 'error' ? 'danger' : type) + ' alert-dismissible fade show';
  alertMessage.textContent = message;
  alertElement.style.display = 'block';
}
</script>
@endsection

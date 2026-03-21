@extends('layouts.app')

@section('title', 'Register - Zay Shop')

@section('content')
<div class="register-wrapper" style="min-height: 100vh; display: flex; align-items: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <!-- Register Card -->
        <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
          <!-- Card Header -->
          <div class="card-header bg-success text-white text-center py-4">
            <h3 class="mb-1">
              <i class="bi bi-person-plus-fill"></i> Create Your Account
            </h3>
            <p class="text-light mb-0 small">Join our community and start shopping today</p>
          </div>

          <!-- Card Body -->
          <div class="card-body p-4">
            <!-- Error Alert -->
            <div id="registerAlert" class="alert alert-danger alert-dismissible fade" style="display: none;">
              <button type="button" class="btn-close" onclick="closeAlert()"></button>
              <i class="bi bi-exclamation-circle"></i>
              <span id="alertMessage"></span>
            </div>

            <!-- Register Form -->
            <form id="registerForm" method="POST" action="/register" novalidate>
              @csrf

              <!-- Username Field -->
              <div class="mb-3">
                <label for="register-username" class="form-label fw-bold">
                  <i class="bi bi-person-circle"></i> Username
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="bi bi-at text-success"></i>
                  </span>
                  <input 
                    type="text" 
                    class="form-control form-control-lg border-0 ps-0" 
                    id="register-username" 
                    name="username"
                    placeholder="Choose your username"
                    pattern="[a-zA-Z0-9._-]{3,}"
                    required
                  >
                  <span class="input-group-text bg-light border-0 validationIcon" style="display: none;">
                    <i class="bi bi-check-circle text-success"></i>
                  </span>
                </div>
                <small class="d-block mt-1 text-muted">3-20 characters, letters, numbers, underscore, dash, dot</small>
                <small class="d-block text-danger" id="username-error" style="display: none;"></small>
              </div>

              <!-- Email Field -->
              <div class="mb-3">
                <label for="register-email" class="form-label fw-bold">
                  <i class="bi bi-envelope-fill"></i> Email Address
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="bi bi-envelope text-success"></i>
                  </span>
                  <input 
                    type="email" 
                    class="form-control form-control-lg border-0 ps-0" 
                    id="register-email" 
                    name="email"
                    placeholder="your@email.com"
                    required
                  >
                  <span class="input-group-text bg-light border-0 validationIcon" style="display: none;">
                    <i class="bi bi-check-circle text-success"></i>
                  </span>
                </div>
                <small class="d-block text-danger" id="email-error" style="display: none;"></small>
              </div>

              <!-- Password Field -->
              <div class="mb-3">
                <label for="register-password" class="form-label fw-bold">
                  <i class="bi bi-key-fill"></i> Password
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="bi bi-lock text-success"></i>
                  </span>
                  <input 
                    type="password" 
                    class="form-control form-control-lg border-0 ps-0" 
                    id="register-password" 
                    name="password"
                    placeholder="Create a strong password"
                    minlength="8"
                    required
                  >
                  <button type="button" class="btn btn-light border-0" onclick="togglePasswordField('register-password', this)">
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

              <!-- Confirm Password Field -->
              <div class="mb-3">
                <label for="register-password-confirm" class="form-label fw-bold">
                  <i class="bi bi-key-fill"></i> Confirm Password
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="bi bi-lock text-success"></i>
                  </span>
                  <input 
                    type="password" 
                    class="form-control form-control-lg border-0 ps-0" 
                    id="register-password-confirm" 
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    required
                  >
                  <span class="input-group-text bg-light border-0 confirmIcon" style="display: none;">
                    <i class="bi bi-check-circle text-success"></i>
                  </span>
                </div>
                <small class="d-block text-danger" id="password-confirm-error" style="display: none;"></small>
              </div>

              <!-- Password Requirements -->
              <div class="password-requirements alert alert-info py-2 small mb-3" style="font-size: 12px;">
                <strong>Password must contain:</strong>
                <ul class="mb-0 ps-3">
                  <li><span id="req-length">At least 8 characters</span></li>
                  <li><span id="req-upper">Uppercase letter (A-Z)</span></li>
                  <li><span id="req-lower">Lowercase letter (a-z)</span></li>
                  <li><span id="req-number">Number or special character</span></li>
                </ul>
              </div>

              <!-- Terms & Conditions -->
              <div class="mb-3">
                <div class="form-check">
                  <input 
                    class="form-check-input" 
                    type="checkbox" 
                    id="agreeTerms" 
                    name="agree_terms"
                    required
                  >
                  <label class="form-check-label small" for="agreeTerms">
                    I agree to the 
                    <a href="#" target="_blank" class="text-success fw-bold text-decoration-none">Terms of Service</a> 
                    and 
                    <a href="#" target="_blank" class="text-success fw-bold text-decoration-none">Privacy Policy</a>
                  </label>
                </div>
                <small class="d-block text-danger" id="terms-error" style="display: none;"></small>
              </div>

              <!-- Submit Button -->
              <button 
                type="submit" 
                class="btn btn-success btn-lg w-100 fw-bold mb-3"
                id="submitBtn"
              >
                <i class="bi bi-person-plus-fill"></i> Create Account
              </button>
            </form>

            <!-- Divider -->
            <hr class="my-3">

            <!-- Login Link -->
            <p class="text-center text-muted mb-0">
              Already have an account? 
              <a href="/login" class="text-success fw-bold text-decoration-none">
                Sign in here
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
          <div class="col-4">
            <i class="bi bi-shield-check"></i> <br> Secure SSL
          </div>
          <div class="col-4">
            <i class="bi bi-lightning-charge"></i> <br> Instant Activation
          </div>
          <div class="col-4">
            <i class="bi bi-hand-thumbs-up"></i> <br> 100% Free
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.register-wrapper {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  position: relative;
}

.register-wrapper::before {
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

.validationIcon,
.confirmIcon {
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

/* Password Requirements */
.password-requirements {
  background-color: #e7f3ff !important;
  border-left: 3px solid #28a745;
}

.password-requirements span {
  transition: all 0.2s ease;
}

.password-requirements span.met {
  opacity: 0.5;
  text-decoration: line-through;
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

.btn-success[disabled] {
  opacity: 0.7;
  cursor: not-allowed;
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
const registerForm = document.getElementById('registerForm');
const usernameField = document.getElementById('register-username');
const emailField = document.getElementById('register-email');
const passwordField = document.getElementById('register-password');
const confirmField = document.getElementById('register-password-confirm');
const submitBtn = document.getElementById('submitBtn');
const passwordStrength = document.getElementById('passwordStrength').querySelector('.strength-bar');
const strengthText = document.getElementById('strengthText');

// Username Validation
usernameField.addEventListener('input', function() {
  const value = this.value.trim();
  const isValid = /^[a-zA-Z0-9._-]{3,20}$/.test(value);
  
  if (value.length > 0) {
    if (isValid) {
      this.parentElement.querySelector('.validationIcon').style.display = 'flex';
      document.getElementById('username-error').style.display = 'none';
    } else {
      this.parentElement.querySelector('.validationIcon').style.display = 'none';
      document.getElementById('username-error').textContent = '✗ Username must be 3-20 characters';
      document.getElementById('username-error').style.display = 'block';
    }
  }
});

// Email Validation
emailField.addEventListener('input', function() {
  const value = this.value.trim();
  const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
  
  if (value.length > 0) {
    if (isValid) {
      this.parentElement.querySelector('.validationIcon').style.display = 'flex';
      document.getElementById('email-error').style.display = 'none';
    } else {
      this.parentElement.querySelector('.validationIcon').style.display = 'none';
      document.getElementById('email-error').textContent = '✗ Please enter a valid email';
      document.getElementById('email-error').style.display = 'block';
    }
  }
});

// Password Strength & Requirements
passwordField.addEventListener('input', function() {
  const password = this.value;
  let strength = 0;

  // Check requirements
  const hasLength = password.length >= 8;
  const hasUpper = /[A-Z]/.test(password);
  const hasLower = /[a-z]/.test(password);
  const hasNumOrSpecial = /[0-9!@#$%^&*]/.test(password);

  if (hasLength) strength += 25;
  if (hasUpper) strength += 25;
  if (hasLower) strength += 25;
  if (hasNumOrSpecial) strength += 25;

  // Update strength bar
  passwordStrength.style.width = strength + '%';

  // Update requirements display
  document.getElementById('req-length').parentElement.classList.toggle('met', hasLength);
  document.getElementById('req-upper').parentElement.classList.toggle('met', hasUpper);
  document.getElementById('req-lower').parentElement.classList.toggle('met', hasLower);
  document.getElementById('req-number').parentElement.classList.toggle('met', hasNumOrSpecial);

  // Update strength text
  if (strength === 0) {
    strengthText.textContent = 'No password';
    strengthText.classList.remove('text-success', 'text-warning', 'text-danger');
  } else if (strength < 50) {
    strengthText.textContent = 'Weak password';
    strengthText.classList.remove('text-success', 'text-warning');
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

  // Check confirmation match
  validatePasswordMatch();
});

// Confirm Password Match
confirmField.addEventListener('input', validatePasswordMatch);

function validatePasswordMatch() {
  const password = passwordField.value;
  const confirm = confirmField.value;

  if (confirm.length > 0) {
    if (password === confirm) {
      confirmField.parentElement.querySelector('.confirmIcon').style.display = 'flex';
      document.getElementById('password-confirm-error').style.display = 'none';
    } else {
      confirmField.parentElement.querySelector('.confirmIcon').style.display = 'none';
      document.getElementById('password-confirm-error').textContent = '✗ Passwords do not match';
      document.getElementById('password-confirm-error').style.display = 'block';
    }
  }
}

// Form Submission
registerForm.addEventListener('submit', function(e) {
  e.preventDefault();

  // Validation
  const username = usernameField.value.trim();
  const email = emailField.value.trim();
  const password = passwordField.value;
  const confirm = confirmField.value;
  const agreeTerms = document.getElementById('agreeTerms').checked;

  if (!username || !/^[a-zA-Z0-9._-]{3,20}$/.test(username)) {
    showError('username-error', 'Invalid username format');
    return;
  }

  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showError('email-error', 'Invalid email address');
    return;
  }

  if (password.length < 8) {
    showError('password-error', 'Password must be at least 8 characters');
    return;
  }

  if (password !== confirm) {
    showError('password-confirm-error', 'Passwords do not match');
    return;
  }

  if (!agreeTerms) {
    showError('terms-error', 'You must agree to the terms');
    return;
  }

  // Submit
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Creating...';

  fetch('/register', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      username: username,
      email: email,
      password: password,
      password_confirmation: confirm
    })
  })
  .then(response => {
    if (response.ok) {
      return response.json();
    }
    return response.json().then(data => Promise.reject(data));
  })
  .then(data => {
    showToast('Account created successfully! Redirecting to login...', 'success');
    setTimeout(() => {
      window.location.href = data.redirect || '/login';
    }, 1500);
  })
  .catch(error => {
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="bi bi-person-plus-fill"></i> Create Account';

    if (error.errors) {
      for (const [field, messages] of Object.entries(error.errors)) {
        const errorElement = document.getElementById(`${field}-error`);
        if (errorElement) {
          errorElement.textContent = '✗ ' + messages[0];
          errorElement.style.display = 'block';
        }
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
  document.getElementById('registerAlert').style.display = 'none';
}

function togglePasswordField(fieldId, button) {
  const field = document.getElementById(fieldId);
  const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
  field.setAttribute('type', type);
  button.querySelector('i').classList.toggle('bi-eye-fill');
  button.querySelector('i').classList.toggle('bi-eye-slash-fill');
}

function showToast(message, type = 'info') {
  const alertElement = document.getElementById('registerAlert');
  const alertMessage = document.getElementById('alertMessage');
  
  alertElement.className = 'alert alert-' + (type === 'error' ? 'danger' : type) + ' alert-dismissible fade show';
  alertMessage.textContent = message;
  alertElement.style.display = 'block';
}
</script>
@endsection

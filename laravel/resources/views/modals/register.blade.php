<!-- Register Modal (Simplified) -->
<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 bg-light">
        <h5 class="modal-title fw-bold" id="registerModalLabel">
          <i class="bi bi-person-plus-fill text-success"></i> Create Account
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <form id="registerFormModal" method="POST" action="/register" novalidate>
          @csrf
          <div class="mb-2">
            <label for="modal-register-username" class="form-label fw-bold small">Username</label>
            <input 
              type="text" 
              class="form-control form-control-sm" 
              id="modal-register-username" 
              name="username"
              placeholder="Choose username"
              pattern="[a-zA-Z0-9._-]{3,}"
              required
            >
            <small class="text-danger" id="modal-register-username-error" style="display: none;"></small>
          </div>
          <div class="mb-2">
            <label for="modal-register-email" class="form-label fw-bold small">Email</label>
            <input 
              type="email" 
              class="form-control form-control-sm" 
              id="modal-register-email" 
              name="email"
              placeholder="your@email.com"
              required
            >
            <small class="text-danger" id="modal-register-email-error" style="display: none;"></small>
          </div>
          <div class="mb-2">
            <label for="modal-register-password" class="form-label fw-bold small">Password</label>
            <input 
              type="password" 
              class="form-control form-control-sm" 
              id="modal-register-password" 
              name="password"
              placeholder="8+ characters"
              minlength="8"
              required
            >
            <small class="text-danger" id="modal-register-password-error" style="display: none;"></small>
          </div>
          <div class="mb-2">
            <label for="modal-register-password-confirm" class="form-label fw-bold small">Confirm Password</label>
            <input 
              type="password" 
              class="form-control form-control-sm" 
              id="modal-register-password-confirm" 
              name="password_confirmation"
              placeholder="Confirm password"
              required
            >
            <small class="text-danger" id="modal-register-password-confirm-error" style="display: none;"></small>
          </div>
          <div class="form-check mb-3">
            <input 
              type="checkbox" 
              class="form-check-input" 
              id="modal-agreeTerms" 
              name="agree_terms"
              required
            >
            <label class="form-check-label small" for="modal-agreeTerms">
              I agree to the Terms
            </label>
          </div>
          <button type="submit" class="btn btn-success btn-sm w-100 fw-bold mb-2">
            <i class="bi bi-person-plus-fill"></i> Create Account
          </button>
        </form>
        <hr class="my-2">
        <p class="text-center text-muted small mb-2">
          Already have an account? 
          <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal" class="text-success fw-bold text-decoration-none">Sign in</a>
        </p>
        <p class="text-center text-muted small mb-0">
          <a href="/register" class="text-success text-decoration-none small">Use full registration form</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('registerFormModal').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const username = document.getElementById('modal-register-username').value;
  const email = document.getElementById('modal-register-email').value;
  const password = document.getElementById('modal-register-password').value;
  const passwordConfirm = document.getElementById('modal-register-password-confirm').value;
  
  if (!username || !email || !password || !passwordConfirm) {
    alert('Please fill in all fields');
    return;
  }
  
  if (password !== passwordConfirm) {
    document.getElementById('modal-register-password-confirm-error').textContent = 'Passwords do not match';
    document.getElementById('modal-register-password-confirm-error').style.display = 'block';
    return;
  }
  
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
      password_confirmation: passwordConfirm
    })
  })
  .then(response => {
    if (response.ok) return response.json();
    return response.json().then(data => Promise.reject(data));
  })
  .then(data => {
    alert('Registration successful! Please login.');
    window.location.href = '/login';
  })
  .catch(error => {
    if (error.errors) {
      for (const [field, messages] of Object.entries(error.errors)) {
        const errorElement = document.getElementById(`modal-register-${field}-error`);
        if (errorElement) {
          errorElement.textContent = messages[0];
          errorElement.style.display = 'block';
        }
      }
    }
  });
});
</script>

<!-- Login Modal (Simplified) -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 bg-light">
        <h5 class="modal-title fw-bold" id="loginModalLabel">
          <i class="bi bi-lock-fill text-success"></i> Sign In
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <form id="loginFormModal" method="POST" action="/login" novalidate>
          @csrf
          <div class="mb-3">
            <label for="modal-login-field" class="form-label fw-bold small">Email or Username</label>
            <input 
              type="text" 
              class="form-control form-control-sm" 
              id="modal-login-field" 
              name="email" 
              placeholder="your@email.com or username"
              autocomplete="username"
              required
            >
            <small class="text-danger" id="modal-login-field-error" style="display: none;"></small>
          </div>
          <div class="mb-3">
            <label for="modal-login-password" class="form-label fw-bold small">Password</label>
            <input 
              type="password" 
              class="form-control form-control-sm" 
              id="modal-login-password" 
              name="password" 
              placeholder="Enter your password"
              autocomplete="current-password"
              required
            >
            <small class="text-danger" id="modal-login-password-error" style="display: none;"></small>
          </div>
          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="modal-rememberMe" name="remember">
            <label class="form-check-label small" for="modal-rememberMe">Remember me</label>
          </div>
          <button type="submit" class="btn btn-success btn-sm w-100 fw-bold mb-2">
            <i class="bi bi-box-arrow-in-right"></i> Sign In
          </button>
        </form>
        <hr class="my-2">
        <p class="text-center text-muted small mb-2">
          Don't have an account? 
          <a href="/register" class="text-success fw-bold text-decoration-none">Register now</a>
        </p>
        <p class="text-center text-muted small mb-0">
          <a href="/login" class="text-success text-decoration-none small">Use full page form</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('loginFormModal').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const email = document.getElementById('modal-login-field').value;
  const password = document.getElementById('modal-login-password').value;
  
  if (!email || !password) {
    alert('Please fill in all fields');
    return;
  }
  
  fetch('/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      email: email,
      password: password,
      remember: document.getElementById('modal-rememberMe').checked
    })
  })
  .then(response => {
    if (response.ok) return response.json();
    return response.json().then(data => Promise.reject(data));
  })
  .then(data => {
    if (data.redirect) {
      window.location.href = data.redirect;
    } else {
      window.location.href = '/';
    }
  })
  .catch(error => {
    if (error.errors?.email) {
      document.getElementById('modal-login-field-error').textContent = error.errors.email[0];
      document.getElementById('modal-login-field-error').style.display = 'block';
    }
    if (error.errors?.password) {
      document.getElementById('modal-login-password-error').textContent = error.errors.password[0];
      document.getElementById('modal-login-password-error').style.display = 'block';
    }
  });
});
</script>

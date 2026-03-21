@extends('layouts.app')

@section('content')
<div class="container py-5">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">My Profile</h5>
        </div>
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              {{ session('success') }}
            </div>
          @endif

          <form method="POST" action="/profile/update">
            @csrf
            @method('PATCH')
            
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" value="{{ auth()->user()->username }}" disabled>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ auth()->user()->email }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-12">
                <label for="password" class="form-label">New Password (leave blank if no change)</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-12">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
              </div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Update Profile</button>
              <a href="/" class="btn btn-secondary">Back to Shop</a>
            </div>
          </form>
        </div>
      </div>

      <!-- Account Info Section -->
      <div class="card shadow-sm mt-4">
        <div class="card-header">
          <h5 class="mb-0">Account Information</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Username:</strong> {{ auth()->user()->username }}</p>
              <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            </div>
            <div class="col-md-6">
              <p><strong>Role:</strong> <span class="badge bg-info">{{ ucfirst(auth()->user()->role) }}</span></p>
              <p><strong>Member Since:</strong> {{ auth()->user()->created_at->format('M d, Y') }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="card shadow-sm mt-4">
        <div class="card-header">
          <h5 class="mb-0">Quick Links</h5>
        </div>
        <div class="card-body">
          <div class="list-group">
            <a href="/cart" class="list-group-item list-group-item-action">
              <i class="bi bi-cart"></i> View My Cart
            </a>
            <a href="/orders" class="list-group-item list-group-item-action">
              <i class="bi bi-receipt"></i> Order History
            </a>
            <a href="#" class="list-group-item list-group-item-action" onclick="logout()">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function logout() {
  if (confirm('Are you sure you want to logout?')) {
    fetch('/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
      .then(() => window.location.href = '/')
      .catch(err => console.error(err));
  }
}
</script>
@endsection

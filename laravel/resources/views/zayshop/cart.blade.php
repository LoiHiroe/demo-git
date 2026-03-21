@extends('layouts.app')

@section('content')
<div class="container py-5">
  <div class="row">
    <div class="col-md-8">
      <h2 class="mb-4">Shopping Cart</h2>
      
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

      @if (count($cartItems) > 0)
        <div class="table-responsive">
          <table class="table">
            <thead class="table-light">
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="cart-items">
              @foreach ($cartItems as $id => $item)
              <tr class="cart-item" data-product-id="{{ $id }}">
                <td>
                  <div class="d-flex align-items-center">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="me-2" style="width: 50px; height: 50px; object-fit: cover;">
                    <div>
                      <h6 class="mb-0">{{ $item['name'] }}</h6>
                      <small class="text-muted">ID: {{ $id }}</small>
                    </div>
                  </div>
                </td>
                <td>${{ number_format($item['price'], 2) }}</td>
                <td>
                  <input type="number" class="form-control" style="width: 70px;" value="{{ $item['quantity'] }}" min="1" onchange="updateQuantity(this, {{ $id }})">
                </td>
                <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                <td>
                  <button class="btn btn-sm btn-danger" onclick="removeFromCart({{ $id }})">
                    <i class="bi bi-trash"></i> Remove
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between mb-4">
          <a href="/shop" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Continue Shopping
          </a>
          <button class="btn btn-danger" onclick="clearCart()">
            <i class="bi bi-trash"></i> Clear Cart
          </button>
        </div>
      @else
        <div class="alert alert-info text-center py-5">
          <h5>Your cart is empty</h5>
          <p class="mb-3">Start shopping to add items to your cart.</p>
          <a href="/shop" class="btn btn-primary">Go to Shop</a>
        </div>
      @endif
    </div>

    <!-- Cart Summary (Sidebar) -->
    <div class="col-md-4">
      <div class="card shadow-sm sticky-top" style="top: 20px;">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Order Summary</h5>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal:</span>
              <span id="subtotal">${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
              <span>Discount:</span>
              <span id="discount" class="text-success">${{ number_format($discount, 2) }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <strong>Total:</strong>
              <strong id="total">${{ number_format($total, 2) }}</strong>
            </div>
          </div>

          <!-- Coupon Code -->
          <div class="mb-3">
            <label for="coupon-code" class="form-label">Coupon Code</label>
            <div class="input-group">
              <input type="text" class="form-control" id="coupon-code" placeholder="Enter coupon code">
              <button class="btn btn-outline-secondary" type="button" onclick="applyCoupon()">Apply</button>
            </div>
            <small id="coupon-message" class="d-block mt-2"></small>
          </div>

          @if (auth()->check())
            <button class="btn btn-success w-100 py-2 mb-2" onclick="checkout()">
              <i class="bi bi-credit-card"></i> Proceed to Checkout
            </button>
          @else
            <button class="btn btn-success w-100 py-2 mb-2" onclick="loginToCheckout()">
              <i class="bi bi-box-arrow-in-right"></i> Login to Checkout
            </button>
          @endif
          
          <button class="btn btn-outline-secondary w-100" onclick="continueShopping()">
            Continue Shopping
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function updateQuantity(input, productId) {
  const quantity = input.value;
  if (quantity < 1) {
    input.value = 1;
    return;
  }
  // In a real app, this would update the session/cart
  console.log(`Update product ${productId} quantity to ${quantity}`);
}

function removeFromCart(productId) {
  if (confirm('Remove this item from cart?')) {
    fetch('/cart/remove', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ product_id: productId })
    })
    .then(() => location.reload())
    .catch(err => console.error(err));
  }
}

function clearCart() {
  if (confirm('Clear all items from cart?')) {
    // Implementation for clearing cart
    console.log('Cart cleared');
  }
}

function applyCoupon() {
  const code = document.getElementById('coupon-code').value;
  if (!code) {
    alert('Please enter a coupon code');
    return;
  }
  
  fetch('/cart/apply-coupon', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ coupon_code: code })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      document.getElementById('coupon-message').textContent = '✓ Coupon applied successfully!';
      document.getElementById('coupon-message').className = 'text-success d-block mt-2';
      location.reload();
    } else {
      document.getElementById('coupon-message').textContent = data.message || 'Invalid coupon code';
      document.getElementById('coupon-message').className = 'text-danger d-block mt-2';
    }
  })
  .catch(err => console.error(err));
}

function checkout() {
  window.location.href = '/checkout';
}

function loginToCheckout() {
  var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
  loginModal.show();
}

function continueShopping() {
  window.location.href = '/shop';
}
</script>
@endsection

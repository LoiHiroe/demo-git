@extends('layouts.app')

@section('content')
<div class="container py-5">
  <h2 class="mb-4">Order History</h2>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      {{ session('success') }}
    </div>
  @endif

  @if ($orders->count() > 0)
    <div class="row">
      @foreach ($orders as $order)
      <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
          <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Order #{{ $order->id }}</h6>
            <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger') }}">
              {{ ucfirst($order->status) }}
            </span>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
              <p class="mb-1"><strong>Items:</strong> {{ $order->items->count() }}</p>
              <p class="mb-0"><strong>Subtotal:</strong> ${{ number_format($order->sub_total, 2) }}</p>
            </div>

            @if ($order->discount_amount > 0)
            <div class="alert alert-info py-2 mb-3">
              <small>
                <strong>Discount:</strong> -${{ number_format($order->discount_amount, 2) }}
                @if ($order->coupon)
                  (Code: <code>{{ $order->coupon->code }}</code>)
                @endif
              </small>
            </div>
            @endif

            <div class="d-flex justify-content-between align-items-center">
              <h5 class="mb-0">Total: <span class="text-primary">${{ number_format($order->final_total, 2) }}</span></h5>
              <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#order-{{ $order->id }}">
                View Details
              </button>
            </div>
          </div>
        </div>

        <!-- Order Items Details (Collapsible) -->
        <div class="collapse mt-2" id="order-{{ $order->id }}">
          <div class="card card-body bg-light">
            <h6 class="mb-3">Order Items:</h6>
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Price</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($order->items as $item)
                <tr>
                  <td>{{ $item->product->name }}</td>
                  <td>{{ $item->quantity }}</td>
                  <td>${{ number_format($item->price, 2) }}</td>
                  <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>

            <div class="mt-3">
              <a href="/orders/{{ $order->id }}" class="btn btn-sm btn-outline-primary">
                View Full Invoice
              </a>
              @if ($order->status === 'pending')
              <button class="btn btn-sm btn-outline-danger" onclick="cancelOrder({{ $order->id }})">
                Cancel Order
              </button>
              @endif
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  @else
    <div class="alert alert-info text-center py-5">
      <h5>No orders yet</h5>
      <p class="mb-3">You haven't placed any orders yet. Start shopping to create your first order!</p>
      <a href="/shop" class="btn btn-primary">Go to Shop</a>
    </div>
  @endif

  <div class="mt-4">
    <a href="/profile" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Back to Profile
    </a>
    <a href="/shop" class="btn btn-primary">
      <i class="bi bi-shop"></i> Continue Shopping
    </a>
  </div>
</div>

<script>
function cancelOrder(orderId) {
  if (confirm('Are you sure you want to cancel this order?')) {
    fetch(`/orders/${orderId}/cancel`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Order cancelled successfully');
        location.reload();
      } else {
        alert(data.message || 'Failed to cancel order');
      }
    })
    .catch(err => {
      console.error(err);
      alert('An error occurred');
    });
  }
}
</script>
@endsection

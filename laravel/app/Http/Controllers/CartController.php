<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity;
        } else {
            $product = Product::findOrFail($productId);
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
            ];
        }

        session()->put('cart', $cart);
        return $this->recalculateCart();
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required']);
        $cart = session()->get('cart', []);
        
        if(isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);
        }

        return $this->recalculateCart();
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        
        $coupon = Coupon::where('code', $request->code)->where('is_active', true)->first();
        
        if (!$coupon) {
            return response()->json(['errors' => ['coupon' => ['Mã giảm giá không hợp lệ hoặc đã hết hạn']]], 422);
        }

        // Lưu Voucher vào Session
        session()->put('coupon', $coupon);
        return $this->recalculateCart();
    }

    private function recalculateCart()
    {
        $cart = session()->get('cart', []);
        $coupon = session()->get('coupon');
        
        $subTotal = 0;
        foreach ($cart as $id => $details) {
            $subTotal += $details['price'] * $details['quantity'];
        }

        $discountValue = 0;
        $couponRemoved = false;

        if ($coupon) {
            // Polymorphic logic: Kiểm tra nếu coupon chỉ áp dụng cho sản phẩm và sản phẩm đã bị xóa khỏi giỏ
            $isValid = false;
            
            if ($coupon->apply_to_type === 'all') {
                $isValid = true;
            } elseif ($coupon->apply_to_type === 'product' && isset($cart[$coupon->apply_to_id])) {
                $isValid = true;
            }
            
            if ($isValid) {
                if ($coupon->discount_type === 'percent') {
                     $discountValue = ($subTotal * $coupon->value) / 100;
                } else {
                     $discountValue = $coupon->value;
                }
            } else {
                session()->forget('coupon');
                $coupon = null;
                $couponRemoved = true;
            }
        }
        
        $finalTotal = max(0, $subTotal - $discountValue);

        return response()->json([
            'sub_total' => round($subTotal, 2),
            'discount_amount' => round($discountValue, 2),
            'final_total' => round($finalTotal, 2),
            'coupon_active' => $coupon ? true : false,
            'coupon_removed_alert' => $couponRemoved,
            'cart_count' => count($cart),
            'message' => 'Giỏ hàng đã cập nhật thành công'
        ]);
    }
}

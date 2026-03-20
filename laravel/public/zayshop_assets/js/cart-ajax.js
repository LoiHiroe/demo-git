// Zay Shop Cart Gamification - Frontend AJAX
document.addEventListener('DOMContentLoaded', () => {
    
    const couponForm = document.getElementById('coupon-form');
    if (couponForm) {
        couponForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const codeInput = document.getElementById('coupon_code');
            const code = codeInput.value;
            
            fetch('/cart/apply-coupon', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ code: code })
            })
            .then(res => res.json().then(data => ({status: res.status, body: data})))
            .then(res => {
                if (res.status === 422) {
                    // 1. Shake Effect for error
                    const totalsContainer = document.getElementById('cart-totals-container');
                    if (totalsContainer) {
                        totalsContainer.style.animation = "shake 0.5s";
                        setTimeout(() => totalsContainer.style.animation = "", 500);
                    }
                    
                    // 2. Auto Focus back to input
                    codeInput.focus();
                    
                    // 3. Hiển thị Toast lỗi (Thay vì alert)
                    console.error("Lỗi mã giảm giá: ", res.body.errors.coupon[0]);
                } else if (res.status === 200) {
                    // 1. Odometer counting down effect (Gamification nhảy số)
                    animateValue("sub-total", parseFloat(res.body.sub_total));
                    animateValue("discount-amount", parseFloat(res.body.discount_amount));
                    animateValue("final-total", parseFloat(res.body.final_total));
                }
            })
            .catch(error => console.error('Error:', error));
        });
    }

    // Thuật toán đếm số lùi Odometer tinh tế
    function animateValue(id, end) {
        const obj = document.getElementById(id);
        if (!obj) return;
        let start = parseFloat(obj.innerHTML) || 0;
        const duration = 1000; // 1 giây
        let startTimestamp = null;
        
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1); // Từ 0 -> 1
            // Cập nhật số dần dần
            obj.innerHTML = (start + progress * (end - start)).toFixed(2);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                obj.innerHTML = end.toFixed(2); // Fix chính xác đuôi số
            }
        };
        window.requestAnimationFrame(step);
    }
});

/* Cần khai báo CSS Keyframe này ở public/zayshop_assets/css/custom.css
@keyframes shake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  50% { transform: translateX(5px); }
  75% { transform: translateX(-5px); }
  100% { transform: translateX(0); }
}
*/

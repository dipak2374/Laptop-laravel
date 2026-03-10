@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>Checkout</title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
	<style>
		* {
		    box-sizing: border-box;
		    font-family: 'Poppins', sans-serif;
		    margin: 0;
		    padding: 0;
		}
	
		:root {
	
			--primary: #12c722;
		    --primary-light: rgba(18, 199, 102, 0.3);
		    --secondary: #0ea85a;
		    --accent: #fff400;
		    --bg-page: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
		    --bg-card: #ffffff;
		    --bg-input: #fafafa;
		    --text-dark: #1f2937;
		    --text-muted: #666666;
		    --text-white: #ffffff;
		    --border-light: #e0e0e0;
		    --border-soft: #f0f0f0;
		    --danger: #ef4444;
		    --shadow-card: 0 15px 40px rgba(0,0,0,0.12);
		    --shadow-hover: 0 20px 50px rgba(0,0,0,0.15);
		}
	
		body {
		    background: var(--bg-page);
		    min-height: 100vh;
		}
	
		.checkout-hero {
		    max-width: 1100px;
		    margin: auto;
		}
	
		.checkout-hero h2 {
		    color: var(--secondary);
		}
	
		.wrap {
		    max-width: 1100px;
		    margin: auto;
		    display: grid;
		    grid-template-columns: 1fr 380px;
		    gap: 20px;
		}
	
		.card {
		    background: var(--bg-card);
		    padding: 25px;
		    border-radius: 16px;
		    box-shadow: var(--shadow-card);
		    transition: all 0.3s ease;
		}
	
		.card:hover {
		    transform: translateY(-2px);
		    box-shadow: var(--shadow-hover);
		}
	
		.card h3 {
		    color: var(--secondary);
		}
	
		.products-grid {
		    display: grid;
		    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
		    gap: 20px;
		    margin-bottom: 20px;
		}
	
		.product-card {
		    background: var(--bg-card);
		    border: 2px solid var(--border-soft);
		    border-radius: 12px;
		    padding: 15px;
		    transition: all 0.3s ease;
		    display: flex;
		    flex-direction: column;
		}
	
		.product-card:hover {
		    transform: translateY(-5px);
		    box-shadow: 0 0 8px var(--primary-light);
		    border-color: var(--primary);
		}
	
		.product-card img {
		    width: 100%;
		    height: 180px;
		    object-fit: cover;
		    border-radius: 10px;
		    margin-bottom: 12px;
		    border: 1px solid var(--border-light);
		}
	
		.product-card-info {
		    flex: 1;
		    display: flex;
		    flex-direction: column;
		}
	
		.product-card-name {
		    font-size: 16px;
		    font-weight: 600;
		    color: var(--text-dark);
		    margin-bottom: 8px;
		}
	
		.product-card-price {
		    font-size: 14px;
		    color: var(--text-muted);
		    margin-bottom: 10px;
		}
	
		.product-card-subtotal {
		    font-size: 16px;
		    font-weight: 600;
		    color: var(--text-dark);
		    margin-top: auto;
		    padding-top: 10px;
		    border-top: 1px solid var(--border-soft);
		}
	
		.qty {
		    display: flex;
		    align-items: center;
		    justify-content: space-between;
		}
	
		.qty button {
		    width: 32px;
		    height: 32px;
		    border-radius: 6px;
		    border: 2px solid #ddd;
		    background: #f5f5f5;
		    cursor: pointer;
		    font-size: 16px;
		    font-weight: 600;
		    transition: 0.2s;
		}
	
		.qty button:hover {
		    background: #000;
		    color: #fff;
		    border-color: #000;
		}
	
		.qty span {
		    min-width: 30px;
		    text-align: center;
		    font-weight: 600;
		}
	
		.remove-item-btn {
		    background: none;
		    border: none;
		    color: var(--danger);
		    cursor: pointer;
		    font-size: 18px;
		    align-self: flex-end;
		    transition: transform 0.2s;
		}
	
		.remove-item-btn:hover {
		    transform: scale(1.2);
		}
	
		.coupon-input-group input {
		    border-radius: 10px;
		    border: 1px solid var(--border-light);
		}
	
		.coupon-input-group input:focus {
		    outline: none;
		    border-color: var(--primary);
		    box-shadow: 0 0 8px var(--primary-light);
		}
	
		.coupon-input-group button {
		    padding: 8px 12px;
		    cursor: pointer;
		    background: var(--primary);
		    border: none;
		    border-radius: 10px;
		    color: var(--text-white);
		}
	
		.coupon-input-group button:hover {
		    background: var(--accent);
		    color: #000;
		}
	
		.cart-summary {
		    font-weight: 600;
		    text-align: right;
		    font-size: 18px;
		    color: #333;
		    padding-top: 15px;
		    border-top: 2px solid var(--border-soft);
		}
	
		.form-control {
		    width: 100%;
		    padding: 12px 15px;
		    margin-bottom: 12px;
		    border: 2px solid var(--border-light);
		    border-radius: 10px;
		    background: var(--bg-input);
		    transition: 0.3s;
		}
	
		.form-control:focus {
		    outline: none;
		    border-color: var(--primary);
		    background: #fff;
		    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
		}
	
		textarea.form-control {
		    resize: vertical;
		    min-height: 100px;
		}
	
		.place-btn {
		    width: 100%;
		    padding: 14px;
		    background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
		    color: var(--text-white);
		    border: none;
		    border-radius: 10px;
		    cursor: pointer;
		    font-size: 16px;
		    font-weight: 600;
		    margin-top: 10px;
		    transition: 0.3s;
		}
	
		.place-btn:hover {
		    transform: translateY(-2px);
		    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
		}
	
		h2 {
		    font-size: 32px;
		    color: var(--text-dark);
		    margin-bottom: 25px;
		}
	
		h3 {
		    font-size: 20px;
		    margin-bottom: 18px;
		}
	
		@media (max-width: 900px) {
		    .wrap {
		        grid-template-columns: 1fr;
		    }
	
		    h2 {
		        font-size: 24px;
		    }
		}
	</style>
</head>
<body>

<section class="checkout-hero">
	<h2 style="margin-bottom:16px;">Checkout</h2>
</section>

<div class="wrap">
	<div class="card">
		<h3>Your Items</h3>

		@php
			$cart = $cart ?? [];
			$subtotal = collect($cart)->sum(fn($it)=> (float)$it['price'] * $it['quantity']);
			// Don't auto-apply coupon - user must manually apply it
			$discount = 0;
			$total = $subtotal;
		@endphp

		@if(count($cart) > 0)
			<div class="products-grid">
				@foreach($cart as $productId => $item)
					<div class="product-card" id="item-{{ $productId }}">
						@if(!empty($item['image']))
							<img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}">
						@else
							<img src="https://via.placeholder.com/300x200" alt="{{ $item['name'] }}">
						@endif

						<div class="product-card-info">
							<div class="product-card-name">{{ $item['name'] }}</div>
							<div class="product-card-price">Price: ₹{{ number_format((float)$item['price'], 2) }}</div>

							<div class="product-card-qty">
								<span style="font-size: 13px; color: #666;">Quantity:</span>
								<div class="qty" style="display:flex; align-items:center; gap:6px;">
									<button type="button" onclick="changeQty({{ $productId }}, -1)">−</button>
									<span id="qty-{{ $productId }}">{{ $item['quantity'] }}</span>
									<button type="button" onclick="changeQty({{ $productId }}, 1)">+</button>
								</div>
							</div>

							<div class="product-card-subtotal">
								Subtotal: ₹<span id="sub-{{ $productId }}">{{ number_format((float)$item['price'] * $item['quantity'], 2) }}</span>
							</div>
						</div>

						<button class="remove-item-btn" onclick="removeItem({{ $productId }})" title="Remove item">✖</button>
					</div>
				@endforeach
			</div>

			<div style="margin-top:20px; text-align:right; padding-top:20px; border-top: 2px solid #f0f0f0;" class="cart-summary">
				<div style="margin-bottom: 8px; font-size: 16px; color: #666;">
					Subtotal: ₹<span id="subtotal-display">{{ number_format($subtotal, 2) }}</span>
				</div>
				<div id="discount-row" style="margin-bottom: 8px; font-size: 16px; @if($discount > 0) color: #ef4444; @else color: #999; display: none; @endif">
					Discount: -₹<span id="discount-display">{{ number_format($discount, 2) }}</span>
				</div>
				<div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e0e0e0;">
					<strong style="font-size: 22px; color: #1f2937;">Total: ₹<span id="total">{{ number_format($total, 2) }}</span></strong>
				</div>
			</div>

		@else
			<div style="padding:30px; text-align:center; color:#666;">
				<p style="font-size: 18px; margin-bottom: 10px;">Your cart is empty.</p>
				<a href="{{ route('shope') }}" style="display: inline-block; margin-top: 15px; padding: 10px 25px; background: #12c766; color: #fff; text-decoration: none; border-radius: 30px;">Continue Shopping</a>
			</div>
		@endif
	</div>

	<div class="card">
		<h3>Shipping & Contact</h3>

		<form method="POST" action="{{ route('checkout.submit') }}" id="checkout-form">
			@csrf

			<input name="name" type="text" class="form-control" placeholder="Full name" value="{{ optional(auth()->user())->name }}" required>
			<input name="email" type="email" class="form-control" placeholder="Email" value="{{ optional(auth()->user())->email }}" required>
			<textarea name="address" class="form-control" placeholder="Shipping address" rows="4" required>{{ old('address') }}</textarea>
			<input name="mobile" type="text" class="form-control" placeholder="Mobile number" value="{{ old('mobile') }}" required>

			<div style="margin-bottom:12px; font-size:14px; color:#333; padding: 15px; background: #f9fafb; border-radius: 8px;">
				<div style="margin-bottom: 6px;">
					<span style="color: #666;">Subtotal:</span> ₹<strong id="order-subtotal">{{ number_format($subtotal, 2) }}</strong>
				</div>
				<div id="order-discount-row" style="margin-bottom: 6px; @if($discount <= 0) display: none; @endif">
					<span style="color: #ef4444;">Discount:</span> -₹<strong id="order-discount" style="color: #ef4444;">{{ number_format($discount, 2) }}</strong>
				</div>
				<div style="margin-top: 10px; padding-top: 10px; border-top: 2px solid #e0e0e0;">
					<div style="margin-bottom: 4px;">
						<span style="color: #12c766; font-weight: 600;">Payment Amount:</span>
					</div>
					<div style="font-size: 24px; font-weight: 700; color: #1f2937;">
						₹<span id="order-total">{{ number_format($total, 2) }}</span>
					</div>
				</div>

				<div style="margin-top:15px;">
					<div id="checkout-coupon-area">
						<div id="checkout-coupon-input-group" class="coupon-input-group">
							<input type="text" id="checkout-coupon-code" placeholder="Coupon code" style="padding:8px; width:60%; max-width:200px; display:inline-block;">
							<button type="button" onclick="applyCheckoutCoupon()">Apply</button>
						</div>
						<div id="checkout-coupon-message" style="color:red; margin-top:8px"></div>
						<div id="checkout-applied-coupon" style="display:none; margin-top:8px;">
							Applied: <strong id="checkout-applied-code"></strong> — Discount: ₹<span id="checkout-coupon-discount">0.00</span>
							<button type="button" onclick="removeCheckoutCoupon()" style="margin-left:12px; padding:6px 10px;">Remove</button>
						</div>
					</div>
				</div>
			</div>

			<!-- Razorpay Payment Button -->
			<button type="button" id="rzp-button" class="place-btn" style="background:#12c766;">
				Pay ₹<span id="rzp-button-amount">{{ number_format($total, 2) }}</span> with Razorpay
			</button>
		</form>
	</div>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
	const form = document.getElementById('checkout-form');
	const rzpButton = document.getElementById('rzp-button');

	@php
		$totalAmount = collect($cart)->sum(fn($it)=> (float)$it['price'] * $it['quantity']);
	@endphp

	let totalAmount = {{ $totalAmount ?? 0 }};
	const initialCoupon = null;
	const initialDiscount = 0;

	rzpButton.addEventListener('click', function(e) {
		e.preventDefault();

		// Validate form
		const name = form.querySelector('[name="name"]').value.trim();
		const email = form.querySelector('[name="email"]').value.trim();
		const address = form.querySelector('[name="address"]').value.trim();
		const mobile = form.querySelector('[name="mobile"]').value.trim();

		if (!name || !email || !address || !mobile) {
			alert('Please fill all fields');
			return;
		}

			// Get the final total from the displayed order total (ensures it matches what user sees)
			const orderTotalEl = document.getElementById('order-total');
			const finalAmount = orderTotalEl ? parseFloat(orderTotalEl.innerText.replace(/,/g, '')) : 0;

			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

			fetch('{{ route("payment.create") }}', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-CSRF-TOKEN': csrfToken
			},
			body: JSON.stringify({
				name: name,
				email: email,
				address: address,
				mobile: mobile,
					amount: finalAmount
			})
		})
		.then(res => res.json())
		.then(data => {
			if (data.success) {
				const options = {
					key: '{{ env("RAZORPAY_KEY") }}',
					amount: data.amount, // Already in paise from backend
					currency: 'INR',
					name: 'Deal Buddy',
					description: 'Order Payment',
					order_id: data.order_id,
					handler: function(response) {
						verifyPayment(response);
					},
					prefill: {
						name: name,
						email: email,
						contact: mobile
					},
					theme: {
						color: '#000'
					}
				};

				const rzp = new Razorpay(options);
				rzp.open();
			} else {
				alert('Error: ' + data.message);
			}
		})
		.catch(err => {
			console.error(err);
			alert('Payment initiation failed');
		});
	});

	function verifyPayment(response) {
		const name = form.querySelector('[name="name"]').value;
		const email = form.querySelector('[name="email"]').value;
		const address = form.querySelector('[name="address"]').value;
		const mobile = form.querySelector('[name="mobile"]').value;

		const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

		fetch('{{ route("payment.verify") }}', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-CSRF-TOKEN': csrfToken
			},
			body: JSON.stringify({
				name: name,
				email: email,
				address: address,
				mobile: mobile,
				razorpay_payment_id: response.razorpay_payment_id,
				razorpay_order_id: response.razorpay_order_id,
				razorpay_signature: response.razorpay_signature
			})
		})
		.then(res => res.json())
		.then(data => {
			if (data.success) {
				alert('Payment successful! Order placed.');
				window.location.href = '{{ route("order") }}';
			} else {
				alert('Payment verification failed: ' + data.message);
			}
		})
		.catch(err => {
			console.error(err);
			alert('Verification error');
		});
	}

	function changeQty(productId, val) {
		const qtyElement = document.getElementById('qty-' + productId);
		let currentQty = parseInt(qtyElement.innerText);
		currentQty += val;
		if (currentQty < 1) currentQty = 1;

		const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

		fetch('/cart/update', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-CSRF-TOKEN': csrfToken
			},
			body: JSON.stringify({ product_id: productId, quantity: currentQty })
		})
		.then(res => res.json())
		.then(data => {
			if (data.success) {
				qtyElement.innerText = currentQty;
				const price = parseFloat(data.cart[productId].price);
				const sub = price * currentQty;
				document.getElementById('sub-' + productId).innerText = sub.toFixed(2);
				updateTotal(data.cart);
			}
		});
	}

	function removeItem(productId) {
		if (!confirm('Remove this item?')) return;
		const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

		fetch('/cart/remove/' + productId, {
			method: 'POST',
			headers: { 'X-CSRF-TOKEN': csrfToken }
		})
		.then(res => res.json())
		.then(data => {
			const el = document.getElementById('item-' + productId);
			if (el) el.remove();
			if (Object.keys(data.cart).length === 0) location.reload();
			updateTotal(data.cart);
		});
	}

	function updateTotal(cart) {
		let subtotal = 0;
		for (let id in cart) subtotal += cart[id].price * cart[id].quantity;
		// Update totalAmount to reflect current cart state
		totalAmount = subtotal;
		const discount = window.checkoutDiscount || (initialCoupon ? Number(initialCoupon.discount || 0) : 0);
		const finalTotal = Math.max(0, subtotal - discount);

		// Update subtotal displays
		const subtotalEl = document.getElementById('subtotal-display');
		if (subtotalEl) subtotalEl.innerText = subtotal.toFixed(2);
		const orderSubtotalEl = document.getElementById('order-subtotal');
		if (orderSubtotalEl) orderSubtotalEl.innerText = subtotal.toFixed(2);

		// Update discount displays
		const discountEl = document.getElementById('discount-display');
		if (discountEl) discountEl.innerText = discount.toFixed(2);
		const orderDiscountEl = document.getElementById('order-discount');
		if (orderDiscountEl) orderDiscountEl.innerText = discount.toFixed(2);

		// Show/hide discount row
		const discountRow = document.getElementById('discount-row');
		if (discountRow) {
			discountRow.style.display = discount > 0 ? 'block' : 'none';
		}
		const orderDiscountRow = document.getElementById('order-discount-row');
		if (orderDiscountRow) {
			orderDiscountRow.style.display = discount > 0 ? 'block' : 'none';
		}

		// Update total displays
		document.getElementById('total').innerText = finalTotal.toFixed(2);
		const ot = document.getElementById('order-total');
		if (ot) ot.innerText = finalTotal.toFixed(2);

		// Update payment button amount
		const rzpButtonAmount = document.getElementById('rzp-button-amount');
		if (rzpButtonAmount) rzpButtonAmount.innerText = finalTotal.toFixed(2);
	}

	// Checkout coupon handlers - start with no coupon applied
	window.checkoutDiscount = 0;
	window.checkoutCoupon = null;

	function applyCheckoutCoupon() {
		const code = document.getElementById('checkout-coupon-code').value.trim();
		if (!code) {
			document.getElementById('checkout-coupon-message').innerText = 'Please enter a coupon code.';
			return;
		}

		// Clear previous messages
		document.getElementById('checkout-coupon-message').innerText = '';

		const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

		if (!csrfToken) {
			document.getElementById('checkout-coupon-message').innerText = 'CSRF token not found. Please refresh the page.';
			return;
		}

		fetch('{{ route("coupon.apply") }}', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-CSRF-TOKEN': csrfToken,
				'X-Requested-With': 'XMLHttpRequest'
			},
			body: JSON.stringify({ code }),
			credentials: 'same-origin'
		})
		.then(async r => {
			if (!r.ok) {
				// Try to parse error response
				const errorText = await r.text();
				let errorMessage = 'Failed to apply coupon.';
				try {
					const errorJson = JSON.parse(errorText);
					// Handle validation errors
					if (errorJson.errors && errorJson.errors.code) {
						errorMessage = errorJson.errors.code[0] || errorMessage;
					} else {
						errorMessage = errorJson.message || errorMessage;
					}
				} catch (e) {
					if (r.status === 419) {
						errorMessage = 'Session expired. Please refresh the page.';
					} else if (r.status === 401) {
						errorMessage = 'Please login to apply coupon.';
					} else if (r.status === 404) {
						errorMessage = 'Coupon not found.';
					} else if (r.status === 422) {
						errorMessage = 'Invalid coupon code.';
					} else {
						errorMessage = `Error ${r.status}: ${errorText.substring(0, 100)}`;
					}
				}
				throw new Error(errorMessage);
			}
			return r.json();
		})
		.then(data => {
			if (!data.success) {
				document.getElementById('checkout-coupon-message').innerText = data.message || 'Could not apply coupon.';
				return;
			}

			window.checkoutCoupon = data.coupon.code;
			window.checkoutDiscount = Number(data.discount || 0);

			// Show applied coupon and hide input
			const appliedCouponDiv = document.getElementById('checkout-applied-coupon');
			const appliedCodeSpan = document.getElementById('checkout-applied-code');
			const couponDiscountSpan = document.getElementById('checkout-coupon-discount');
			const couponInputGroup = document.getElementById('checkout-coupon-input-group');
			const couponMessage = document.getElementById('checkout-coupon-message');

			if (appliedCouponDiv && appliedCodeSpan && couponDiscountSpan) {
				appliedCodeSpan.innerText = data.coupon.code;
				couponDiscountSpan.innerText = window.checkoutDiscount.toFixed(2);
				appliedCouponDiv.style.display = 'block';
				if (couponInputGroup) couponInputGroup.style.display = 'none';
				if (couponMessage) couponMessage.innerText = '';
			}

			// Recalculate total from current cart state
			let currentSubtotal = 0;
			if (data.cart) {
				for (let id in data.cart) {
					currentSubtotal += data.cart[id].price * data.cart[id].quantity;
				}
			} else {
				currentSubtotal = totalAmount;
			}

			// Update totalAmount to reflect current cart state
			totalAmount = currentSubtotal;

			const finalTotal = Math.max(0, currentSubtotal - window.checkoutDiscount);

			// Update subtotal displays
			const subtotalEl = document.getElementById('subtotal-display');
			if (subtotalEl) subtotalEl.innerText = currentSubtotal.toFixed(2);
			const orderSubtotalEl = document.getElementById('order-subtotal');
			if (orderSubtotalEl) orderSubtotalEl.innerText = currentSubtotal.toFixed(2);

			// Update discount displays
			const discountEl = document.getElementById('discount-display');
			if (discountEl) discountEl.innerText = window.checkoutDiscount.toFixed(2);
			const orderDiscountEl = document.getElementById('order-discount');
			if (orderDiscountEl) orderDiscountEl.innerText = window.checkoutDiscount.toFixed(2);

			// Show discount rows
			const discountRow = document.getElementById('discount-row');
			if (discountRow) discountRow.style.display = 'block';
			const orderDiscountRow = document.getElementById('order-discount-row');
			if (orderDiscountRow) orderDiscountRow.style.display = 'block';

			// Update totals
			document.getElementById('total').innerText = finalTotal.toFixed(2);
			const ot = document.getElementById('order-total');
			if (ot) ot.innerText = finalTotal.toFixed(2);

			// Update payment button amount
			const rzpButtonAmount = document.getElementById('rzp-button-amount');
			if (rzpButtonAmount) rzpButtonAmount.innerText = finalTotal.toFixed(2);
		})
		.catch(err => {
			console.error('Coupon apply error:', err);
			document.getElementById('checkout-coupon-message').innerText = err.message || 'Network error applying coupon. Please try again.';
		});
	}

	function removeCheckoutCoupon() {
		const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

		if (!csrfToken) {
			alert('CSRF token not found. Please refresh the page.');
			return;
		}

		fetch('{{ route("coupon.remove") }}', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-CSRF-TOKEN': csrfToken,
				'X-Requested-With': 'XMLHttpRequest'
			},
			credentials: 'same-origin'
		})
		.then(async r => {
			if (!r.ok) {
				const errorText = await r.text();
				let errorMessage = 'Failed to remove coupon.';
				try {
					const errorJson = JSON.parse(errorText);
					errorMessage = errorJson.message || errorMessage;
				} catch (e) {
					if (r.status === 419) {
						errorMessage = 'Session expired. Please refresh the page.';
					}
				}
				throw new Error(errorMessage);
			}
			return r.json();
		})
		.then(data => {
			if (!data.success) {
				alert(data.message || 'Could not remove coupon.');
				return;
			}
			window.checkoutCoupon = null;
			window.checkoutDiscount = 0;

			// Show input and hide applied coupon
			const appliedCouponDiv = document.getElementById('checkout-applied-coupon');
			const couponInputGroup = document.getElementById('checkout-coupon-input-group');
			const couponInput = document.getElementById('checkout-coupon-code');
			const couponMessage = document.getElementById('checkout-coupon-message');

			if (appliedCouponDiv) appliedCouponDiv.style.display = 'none';
			if (couponInputGroup) couponInputGroup.style.display = 'block';
			if (couponInput) couponInput.value = '';
			if (couponMessage) couponMessage.innerText = '';

			// Recalculate subtotal from cart
			let currentSubtotal = 0;
			if (data.cart) {
				for (let id in data.cart) {
					currentSubtotal += data.cart[id].price * data.cart[id].quantity;
				}
			} else {
				currentSubtotal = Number(data.total || 0);
			}

			totalAmount = currentSubtotal;
			const finalTotal = currentSubtotal;

			// Update subtotal displays
			const subtotalEl = document.getElementById('subtotal-display');
			if (subtotalEl) subtotalEl.innerText = currentSubtotal.toFixed(2);
			const orderSubtotalEl = document.getElementById('order-subtotal');
			if (orderSubtotalEl) orderSubtotalEl.innerText = currentSubtotal.toFixed(2);

			// Update discount displays (set to 0)
			const discountEl = document.getElementById('discount-display');
			if (discountEl) discountEl.innerText = '0.00';
			const orderDiscountEl = document.getElementById('order-discount');
			if (orderDiscountEl) orderDiscountEl.innerText = '0.00';

			// Hide discount rows
			const discountRow = document.getElementById('discount-row');
			if (discountRow) discountRow.style.display = 'none';
			const orderDiscountRow = document.getElementById('order-discount-row');
			if (orderDiscountRow) orderDiscountRow.style.display = 'none';

			// Update totals
			document.getElementById('total').innerText = finalTotal.toFixed(2);
			const ot = document.getElementById('order-total');
			if (ot) ot.innerText = finalTotal.toFixed(2);

			// Update payment button amount
			const rzpButtonAmount = document.getElementById('rzp-button-amount');
			if (rzpButtonAmount) rzpButtonAmount.innerText = finalTotal.toFixed(2);
		})
		.catch(err => {
			console.error('Coupon remove error:', err);
			alert(err.message || 'Network error removing coupon. Please try again.');
		});
	}
</script>

</body>
</html>

<br><br><br>

@include('layout.footer')

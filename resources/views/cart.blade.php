<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.qty button {
    background: #eee;
    border: none;
    padding: 4px 10px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
}
.qty button:hover { background: #ddd; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef0f2;
}
.header {
    background: #fff;
    padding: 15px 30px;
    font-weight: bold;
    box-shadow: 0 1px 4px rgba(0,0,0,.1);
}
.container {
    max-width: 1200px;
    margin: 25px auto;
    display: flex;
    gap: 25px;
}
.left { flex: 2; }
.step {
    background: #fff;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 6px;
}
.right { flex: 1; }
.cart-box {
    background: #fff;
    padding: 20px;
    border-radius: 6px;
}
.cart-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
}
.qty {
    display: flex;
    align-items: center;
    gap: 8px;
}
.bill {
    margin-top: 15px;
    font-size: 14px;
}
.bill div {
    display: flex;
    justify-content: space-between;
    margin: 6px 0;
}
.total {
    font-weight: bold;
    font-size: 16px;
    border-top: 1px solid #eee;
    padding-top: 10px;
}
.pay-btn {
    background: #60b246;
    color: #fff;
    text-align: center;
    padding: 12px;
    margin-top: 15px;
    border-radius: 6px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="header">🛒 SECURE CHECKOUT</div>

<div class="container">

<!-- LEFT -->
<div class="left">

<div class="step">
    <h3>👤 Account</h3>

    @if($customer)
        <p>
            <strong>{{ $customer->phone }}</strong> |
            {{ $customer->phone }}
            <span style="color:green;">✔ Logged in</span>
        </p>
    @else
        <p>Please login to continue</p>
        <a href="{{ route('login') }}">LOGIN</a>
    @endif
</div>

<!-- ✅ UPDATED ADDRESS SECTION -->
<div class="step">
    <h3>📍 Delivery Address</h3>

    @if($addresses->isNotEmpty())
        @foreach ($addresses as $address)
            <label style="display:block;cursor:pointer;padding:10px;border:1px solid #ddd;border-radius:8px;margin-bottom:10px;">
                <input type="radio"
                       name="address_id"
                       value="{{ $address->id }}"
                       {{ $loop->first ? 'checked' : '' }}>
                <strong>{{ $address->address }}</strong><br>
                {{ $address->city }} - {{ $address->pincode }}
            </label>
        @endforeach
    @else
        <p>No address found</p>
    @endif

    <button onclick="openAddressForm()">➕ Add New Address</button>
</div>

<div id="addressForm" style="display:none;">
    <form method="POST" action="{{ route('address.store') }}">
        @csrf
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="pincode" placeholder="Pincode" required>
        <button type="submit">Save Address</button>
    </form>
</div>

<div class="step">
    <h3>💳 Payment</h3>
</div>

</div>

<!-- RIGHT -->
<div class="right">
<div class="cart-box">

<h3>Your Order</h3>

@php $subtotal = 0; @endphp

@foreach($cart as $item)
    @php
        $itemTotal = $item->product->mrp * $item->quantity;
        $subtotal += $itemTotal;
    @endphp

    <div class="cart-item">
        <div>
            <strong>{{ $item->product->name }}</strong><br>
            ₹{{ $item->product->mrp }}
        </div>

        <div class="qty">
            <button onclick="updateQty({{ $item->id }}, 'decrease')">−</button>
            <span id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
            <button onclick="updateQty({{ $item->id }}, 'increase')">+</button>
            <strong>₹{{ $itemTotal }}</strong>
        </div>
    </div>
@endforeach

@php
    $delivery = 40;
    $gst = round($subtotal * 0.05, 2);
    $total = $subtotal + $delivery + $gst;
@endphp

<div class="bill">
    <div>
        <span>Item Total</span>
        <span>₹{{ $subtotal }}</span>
    </div>
    <div>
        <span>Delivery Fee</span>
        <span>₹{{ $delivery }}</span>
    </div>
    <div>
        <span>GST (5%)</span>
        <span>₹{{ $gst }}</span>
    </div>
    <div class="total">
        <span>TO PAY</span>
        <span>₹{{ $total }}</span>
    </div>
</div>

<div class="pay-btn" onclick="payNow()">PROCEED TO PAY</div>

</div>
</div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
function updateQty(cartId, action) {
    fetch('/cart/update-qty', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            cart_id: cartId,
            action: action
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload(); // reload only if success
        } else {
            alert(data.message); // show stock error
        }
    });
}

function openAddressForm() {
    document.getElementById('addressForm').style.display = 'block';
}

function payNow() {
    let addressRadio = document.querySelector('input[name="address_id"]:checked');
    if (!addressRadio) {
        alert("Please select delivery address");
        return;
    }

    let addressId = addressRadio.value;
    let totalAmount = {{ $total }};

    fetch("{{ route('razorpay.order') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ amount: totalAmount })
    })
    .then(res => res.json())
    .then(data => {
        var rzp = new Razorpay({
            key: data.key,
            amount: data.amount,
            currency: "INR",
            order_id: data.order_id,
            handler: function (response) {
                fetch("{{ route('order.save') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature,
                        address_id: addressId
                    })
                }).then(() => window.location.href = "/customer/orders");
            }
        });
        rzp.open();
    });
}
</script>

</body>
</html>

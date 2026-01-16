<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

@include('customer.header')

<div class="max-w-4xl mx-auto mt-8 px-4">

    <!-- Header -->
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h2 class="text-xl font-bold">
            {{ $order->shop->name ?? 'Shop Name' }}
        </h2>

        <p class="text-sm text-gray-500">
            Order #{{ $order->order_number }} • 
            {{ $order->created_at->format('d M Y, h:i A') }}
        </p>

        <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm
            @if($order->order_status == 'delivered') bg-green-100 text-green-700
            @elseif($order->order_status == 'cancelled') bg-red-100 text-red-700
            @else bg-yellow-100 text-yellow-700
            @endif">
            {{ ucfirst($order->order_status) }}
        </span>
    </div>

    <!-- Items -->
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h3 class="font-semibold mb-4">🛍 Items</h3>

        @foreach($order->items as $item)
        <div class="flex justify-between items-center mb-3">
            <div>
                <p class="font-medium">{{ $item->product->name }}</p>
                <p class="text-sm text-gray-500">
                    Qty: {{ $item->quantity }} × ₹{{ $item->price }}
                </p>
            </div>
            <p class="font-semibold">
                ₹{{ $item->quantity * $item->price }}
            </p>
        </div>
        @endforeach
    </div>

    <!-- Bill Details -->
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h3 class="font-semibold mb-4">💳 Bill Details</h3>

        <div class="flex justify-between text-sm mb-2">
            <span>Item Total</span>
            <span>₹{{ $order->subtotal }}</span>
        </div>

        <div class="flex justify-between text-sm mb-2">
            <span>Delivery Charge</span>
            <span>₹{{ $order->delivery_charge }}</span>
        </div>

        <div class="flex justify-between text-sm mb-2">
            <span>GST</span>
            <span>₹{{ $order->gst_amount }}</span>
        </div>

        <hr class="my-2">

        <div class="flex justify-between font-bold text-lg">
            <span>Total</span>
            <span>₹{{ $order->total_amount }}</span>
        </div>
    </div>

    <!-- Delivery Address -->
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h3 class="font-semibold mb-2">📍 Delivery Address</h3>
        <p class="text-sm text-gray-600">
            {{ $order->address->address ?? '' }},
            {{ $order->address->city ?? '' }} -
            {{ $order->address->pincode ?? '' }}
        </p>
    </div>

    <!-- Actions -->
    <div class="flex gap-4">
        <a href="{{ url('/customer/orders') }}"
           class="w-1/2 text-center bg-gray-200 py-3 rounded-lg font-semibold">
            ← Back to Orders
        </a>

        @if($order->order_status == 'pending')
        <a href="#"
           class="w-1/2 text-center bg-red-500 text-white py-3 rounded-lg font-semibold">
            Cancel Order
        </a>
        @endif
    </div>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">


<div class="max-w-4xl mx-auto mt-8 px-4">

    <h2 class="text-2xl font-bold mb-6">🛒 My Orders</h2>

    @forelse($orders as $order)
    <div class="bg-white rounded-xl shadow-md mb-6 p-5">

        <!-- Order Header -->
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <div>
                <h3 class="font-semibold text-lg">
                    {{ $order->shop->name ?? 'Shop' }}
                </h3>
                <p class="text-sm text-gray-500">
                    Order #{{ $order->order_number }} • 
                    {{ $order->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <span class="px-3 py-1 rounded-full text-sm
                @if($order->order_status == 'delivered') bg-green-100 text-green-700
                @elseif($order->order_status == 'cancelled') bg-red-100 text-red-700
                @else bg-yellow-100 text-yellow-700
                @endif">
                {{ ucfirst($order->order_status) }}
            </span>
        </div>

        <!-- Order Items -->
        <div class="space-y-2">
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span>{{ $item->product->name ?? 'Product' }} × {{ $item->quantity }}</span>
                    <span>₹{{ $item->price }}</span>
                </div>
            @endforeach
        </div>

        <!-- Order Footer -->
        <div class="flex justify-between items-center mt-4 border-t pt-3">
            <div>
                <p class="text-sm text-gray-500">Total Amount</p>
                <p class="font-bold text-lg">₹{{ $order->total_amount }}</p>
            </div>

            <a href="{{ url('order-details/'.$order->id) }}"
               class="text-orange-600 font-semibold hover:underline">
                View Details →
            </a>
             <a href="{{ url('order-Cancel/'.$order->id) }}"
               class="text-orange-600 font-semibold hover:underline">
                Cancel
            </a>
        </div>

    </div>
    @empty
        <div class="text-center text-gray-500 mt-10">
            <p>No orders found 😔</p>
        </div>
    @endforelse

</div>

</body>
</html>

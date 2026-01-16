<!DOCTYPE html>
<html>
<head>
    <title>Delivery Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto py-8">

    <!-- Header -->
    <div class="bg-white p-5 rounded shadow flex justify-between">
        <div>
            <h2 class="text-xl font-bold">🚴 {{ $deliveryBoy->name }}</h2>
            <p>{{ $deliveryBoy->number }} | {{ $deliveryBoy->vehicle_type }}</p>
        </div>
        <a href="#" class="text-red-600">Logout</a>
    </div>

    <!-- Assigned Orders -->
    <div class="mt-6 bg-white p-5 rounded shadow">
        <h3 class="text-lg font-bold mb-4">📦 Active Orders</h3>

       <h2 class="text-2xl font-bold mb-6">Assigned Orders</h2>

@foreach($assignedOrders as $order)
<div class="bg-white p-6 rounded-lg shadow mb-4">

    <h3 class="font-bold text-lg">Order #{{ $order->id }}</h3>

    <p><strong>Shop:</strong> {{ $order->shop->name ?? 'N/A' }}</p>
    <p><strong>Total:</strong> ₹{{ $order->total_amount }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->order_status) }}</p>

    <div class="mt-4 flex gap-3">

        {{-- PICKED BUTTON --}}
        @if(in_array($order->order_status, ['assigned','placed','packed']))
            <form method="POST" action="{{ route('delivery.order.picked', $order->id) }}">
                @csrf
                <button class="bg-yellow-500 text-white px-4 py-2 rounded">
                    Mark Picked
                </button>
            </form>
        @endif
      @if(in_array($order->order_status, ['Picked']))
            <form method="POST" action="{{ route('delivery.order.picked', $order->id) }}">
                @csrf
                <button class="bg-yellow-500 text-white px-4 py-2 rounded">
                    Mark Delivery
                </button>
            </form>
        @endif
        {{-- DELIVERED BUTTON --}}
        @if($order->order_status === 'picked')
            <form method="POST" action="{{ route('delivery.order.delivered', $order->id) }}">
                @csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Mark Delivered
                </button>
            </form>
        @endif

    </div>
</div>
@endforeach

    </div>

    <!-- Completed Orders -->
    <div class="mt-6 bg-white p-5 rounded shadow">
        <h3 class="text-lg font-bold mb-4">✅ Completed Orders</h3>

        @forelse($completedOrders as $order)
            <div class="border p-3 mb-2 rounded bg-gray-50">
                Order #{{ $order->order_number }} – ₹{{ $order->total_amount }}
            </div>
        @empty
            <p>No completed orders</p>
        @endforelse
    </div>

</div>

</body>
</html>

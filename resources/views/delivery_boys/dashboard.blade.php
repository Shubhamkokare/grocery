@extends('layouts.delivery_boy')

@section('title', 'Delivery Boy Dashboard')

@section('content')

<div class="bg-gray-100 min-h-screen py-6">

<div class="max-w-5xl mx-auto">

    <!-- Top Profile Card -->
    <div class="bg-white rounded-xl shadow p-5 flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <div class="bg-red-500 text-white w-12 h-12 rounded-full flex items-center justify-center text-xl font-bold">
                {{ strtoupper(substr($deliveryBoy->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-bold">{{ $deliveryBoy->name }}</h2>
                <p class="text-gray-500 text-sm">
                    {{ $deliveryBoy->vehicle_type }} • {{ $deliveryBoy->number }}
                </p>
            </div>
        </div>
        <a href="#" class="text-red-500 font-semibold">Logout</a>
    </div>

    <!-- Active Orders -->
    <h3 class="text-lg font-bold mb-3">🚴 Active Deliveries</h3>

    @forelse($assignedOrders as $order)
    <div class="bg-white rounded-xl shadow mb-4 p-5">

        <!-- Order Header -->
        <div class="flex justify-between items-center">
            <div>
                <h4 class="font-bold text-lg">Order #{{ $order->id }}</h4>
                <p class="text-gray-500 text-sm">
                    {{ optional($order->shop)->name ?? 'Unknown Shop' }}
                </p>
            </div>

            <!-- Status Badge -->
            <span class="
                px-3 py-1 rounded-full text-sm font-semibold
                @if($order->order_status == 'assigned') bg-blue-100 text-blue-700
                @elseif($order->order_status == 'packed') bg-yellow-100 text-yellow-700
                @elseif($order->order_status == 'picked') bg-orange-100 text-orange-700
                @elseif($order->order_status == 'delivered') bg-green-100 text-green-700
                @endif
            ">
                {{ ucfirst($order->order_status) }}
            </span>
        </div>

        <!-- Order Info -->
        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <p><span class="text-gray-500">Total:</span> ₹{{ $order->total_amount }}</p>
            <p><span class="text-gray-500">Payment:</span> COD</p>
        </div>

        <!-- Actions -->
        <div class="mt-5 flex gap-3">

            @if(in_array($order->order_status, ['assigned','placed','packed']))
                <form method="POST" action="{{ route('delivery.order.picked', $order->id) }}">
                    @csrf
                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm">
                        Picked Up
                    </button>
                </form>
            @endif

            @if($order->order_status === 'picked')
                <form method="POST" action="{{ route('delivery.order.delivered', $order->id) }}">
                    @csrf
                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                        Delivered
                    </button>
                </form>
            @endif

        </div>
    </div>
    @empty
        <div class="bg-white p-6 rounded-xl shadow text-center text-gray-500">
            No active orders 🚫
        </div>
    @endforelse

    <!-- Completed Orders -->
    <h3 class="text-lg font-bold mt-8 mb-3">✅ Completed Orders</h3>

    <div class="bg-white rounded-xl shadow p-4">
        @forelse($completedOrders as $order)
            <div class="flex justify-between py-2 border-b last:border-0">
                <span>Order #{{ $order->id }}</span>
                <span class="font-semibold">₹{{ $order->total_amount }}</span>
            </div>
        @empty
            <p class="text-center text-gray-500">No completed orders</p>
        @endforelse
    </div>

</div>
</div>


@endsection

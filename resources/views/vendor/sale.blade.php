@extends('layouts.vendor')

@section('title', 'Orders')

@section('content')

    <div class="bg-white rounded-xl shadow-md p-6">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">Orders</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">

                <!-- Table Header -->
                <thead class="bg-gray-100 text-gray-600 uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">Order ID</th>
                        <th class="px-4 py-3 text-left">Items</th>
                        <th class="px-4 py-3 text-center">Price</th>
                        <th class="px-4 py-3 text-center">Quantity</th>
                        <th class="px-4 py-3 text-center">Total</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y">

                    @foreach ($orders as $order)
                        <tr class="hover:bg-gray-50 align-top">

                            <!-- Order ID -->
                            <td class="px-4 py-4 font-semibold text-gray-800">
                                #{{ $order->id }}
                            </td>

                            <!-- Items -->
                            <td class="px-4 py-4">
                                <div class="space-y-3">
                                    @foreach ($order->items as $item)
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset($item->product->image) }}" class="h-10 w-10 rounded-lg object-cover">

                                            <div>
                                                <p class="font-medium text-gray-800">
                                                    {{ $item->product->name }}
                                                </p>

                                            </div>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-4 font-semibold text-gray-800">
                                {{ $item->price }}
                            </td>
                            <!-- Order Total -->
                            <td class="px-4 py-4 text-center font-semibold">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-4 py-4 text-center font-semibold">
                                ₹{{ $item->total }}
                            </td>


                            <!-- Status -->
                            <td class="px-4 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                        @if($order->order_status === 'placed')
                                            bg-yellow-100 text-yellow-700
                                        @elseif($order->order_status === 'packed')
                                            bg-blue-100 text-blue-700
                                        @else
                                            bg-green-100 text-green-700
                                        @endif
                                    ">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>


                            <!-- Action -->
                            <td class="px-4 py-4 text-center">
                                @if($order->order_status === 'placed')
                                    <form action="{{ route('vendor.order.pack', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded-lg text-xs">
                                            Mark Packed
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-xs">—</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

    </div>

@endsection
@extends('layouts.vendor')

@section('title', 'Vendor Dashboard')

@section('content')

<div class="bg-white p-10 rounded-xl shadow-md mb-8">
    <h2 class="text-3xl font-bold text-gray-800 mb-3">
        Welcome, {{ $vendor->name }} 👋
    </h2>

    <p class="text-gray-600 mb-6">
        Your registered phone:
        <span class="font-semibold">{{ $vendor->phone }}</span>
    </p>

    <a href="{{ route('show.product') }}"
       class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
        Add Product
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-indigo-100 p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold text-indigo-700">Total Products</h3>
        <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $productCount }}</p>
    </div>

    <a href="{{ route('vendor.saleproduct') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Total Sale Product</h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $soldCount }}</p>
        </div>
    </a>

    <a href="{{ route('vendor.Shops') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Total Shop</h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $shops }}</p>
        </div>
    </a>
     <a href="{{ route('vendor.Shops') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Total Revenue</h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $revenue }}</p>
        </div>
    </a>
    <a href="{{ route('vendor.Shops') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Total Orders</h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $totalOrders }}</p>
        </div>
    </a>
     <a href="{{ route('vendor.Shops') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Pending Orders</h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $pendingOrders }}</p>
        </div>
    </a>
     <a href="{{ route('vendor.Shops') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Cancelled Delivery </h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $cancelledOrders }}</p>
        </div>
    </a>
     <a href="{{ route('vendor.Shops') }}">
        <div class="bg-indigo-100 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-indigo-700">Delivered </h3>
            <p class="text-3xl font-bold text-indigo-800 mt-2">{{ $DeliveredOrders }}</p>
        </div>
    </a>
</div>

@endsection

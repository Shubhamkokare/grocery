@extends('layouts.vendor')

@section('title', 'My Account')

@section('content')

<div class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow p-6">

        <h2 class="text-2xl font-bold mb-6">💰 My Account</h2>

        <!-- Vendor Info -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <p class="text-gray-700">
                <strong>Vendor:</strong> {{ $vendor->name ?? 'N/A' }}
            </p>
            <p class="text-gray-700">
                <strong>Phone:</strong> {{ $vendor->phone }}
            </p>
        </div>

        <!-- Amount Cards (ONE ROW) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Total Earnings -->
            <div class="bg-green-100 border border-green-300 rounded-xl p-6 text-center">
                <p class="text-sm text-green-700 font-semibold">
                    Total Earnings
                </p>
                <p class="text-3xl font-bold text-green-800 mt-2">
                    ₹{{ number_format($totalAmount, 2) }}
                </p>
            </div>

            <!-- Pending Amount -->
            <div class="bg-yellow-100 border border-yellow-300 rounded-xl p-6 text-center">
                <p class="text-sm text-yellow-700 font-semibold">
                    Pending Amount
                </p>
                <p class="text-3xl font-bold text-yellow-800 mt-2">
                    ₹{{ number_format($pendingAmount ?? 0, 2) }}
                </p>
            </div>

            <!-- Paid Amount -->
            <div class="bg-blue-100 border border-blue-300 rounded-xl p-6 text-center">
                <p class="text-sm text-blue-700 font-semibold">
                    Paid Amount
                </p>
                <p class="text-3xl font-bold text-blue-800 mt-2">
                    ₹{{ number_format($paidAmount ?? 0, 2) }}
                </p>
            </div>
 <div class="bg-blue-100 border border-blue-300 rounded-xl p-6 text-center">
                <p class="text-sm text-blue-700 font-semibold">
                    Paid TO Delivery Boy
                </p>
                <p class="text-3xl font-bold text-blue-800 mt-2">
                    ₹{{ number_format($paidAmount ?? 0, 2) }}
                </p>
            </div>

        </div>

    </div>

</div>

@endsection

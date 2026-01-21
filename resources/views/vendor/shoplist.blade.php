<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head> 

<body class="bg-gray-100">

<!-- NAVBAR -->
<nav class="bg-white shadow-lg p-4 flex justify-between items-center">
<h1 class="text-2xl font-bold text-indigo-600 capitalize">
    {{ is_numeric(last(Request::segments())) 
        ? str_replace('-', ' ', Request::segment(count(Request::segments()) - 1)) 
        : str_replace('-', ' ', last(Request::segments())) }}
</h1>

    <!-- RIGHT SIDE -->
    <div class="flex items-center gap-4">
        <!-- Profile dropdown (just a button for now) -->
        <a href="{{ route('vendor.profile') }}" 
           class="flex items-center gap-2 bg-indigo-100 px-4 py-2 rounded-lg hover:bg-indigo-200">
            <span class="font-semibold text-indigo-600">👤 {{ $vendor->name }}</span>
        </a>

        <!-- Logout -->
        <a href="{{ route('vendor.logout') }}"
           class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
           Logout
        </a>
    </div>
</nav>


<!-- DASHBOARD LAYOUT -->
<div class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white h-screen shadow-lg p-6">

        <h2 class="text-lg font-bold text-gray-700 mb-6">Menu</h2>

        <ul class="space-y-3 text-gray-700">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('vendor.dashboard') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-indigo-100 hover:text-indigo-600">
                     Dashboard
                </a>
            </li>

            <!-- My Properties -->
            <li>
                <a href="{{ route('product.list') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-indigo-100 hover:text-indigo-600">
                     My Products
                </a>
            </li>

            <!-- Add Pboperty -->
            <li>
                <a href="{{ route('show.product') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-indigo-100 hover:text-indigo-600">
                     Add  product
                </a>
            </li>

            <!-- Update profile -->
            <li>
                <a href="{{ route('vendor.profile') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-indigo-100 hover:text-indigo-600">
                    Update Profile
                </a>
            </li>
                        <!-- Update Account -->

            <li>
                <a href="{{ route('vendor.Account') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-indigo-100 hover:text-indigo-600">
                    My Account
                </a>
            </li>
             <li>
                <a href="{{ route('vendor.sale') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-indigo-100 hover:text-indigo-600">
                    MY Orders
                </a>
            </li>

            <!-- Logout -->
            <li>
                <a href="{{ route('vendor.logout') }}"
                   class="block px-4 py-2 rounded-lg hover:bg-red-100 hover:text-red-600">
                     Logout
                </a>
            </li>

        </ul>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 p-10">

        <div class="bg-white p-10 rounded-xl shadow-md">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">
                Welcome, {{ $vendor->name }} 👋
            </h2>

            <p class="text-gray-600 mb-6">
                Your registered phone:
                <span class="font-semibold">{{ $vendor->phone }}</span>
            </p>

            <a href="#"
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
             Add Product            </a>
        </div>
     <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

</div>
<!-- DATE FILTER -->
<div class="bg-white p-6 rounded-xl shadow-md mb-6">
    <form method="GET" action="{{ route('vendor.saleproduct') }}"
          class="flex flex-col md:flex-row gap-4 items-end">

        <!-- Start Date -->
        <div>
            <label class="block text-sm font-semibold text-gray-600 mb-1">
                Start Date
            </label>
            <input type="date"
                   name="start_date"
                   value="{{ request('start_date') }}"
                   class="border rounded-lg px-4 py-2 w-full">
        </div>

        <!-- End Date -->
        <div>
            <label class="block text-sm font-semibold text-gray-600 mb-1">
                End Date
            </label>
            <input type="date"
                   name="end_date"
                   value="{{ request('end_date') }}"
                   class="border rounded-lg px-4 py-2 w-full">
        </div>

        <!-- Buttons -->
        <div class="flex gap-2">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                Filter
            </button>

            <a href="{{ route('vendor.saleproduct') }}"
               class="bg-gray-300 px-6 py-2 rounded-lg hover:bg-gray-400">
                Reset
            </a>
        </div>
    </form>
</div>
<div class="bg-white p-6 rounded-xl shadow-md mt-6">
    <h3 class="text-xl font-bold text-gray-800 mb-4">
        Shop Wise Sales
    </h3>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-indigo-100">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Shop Name</th>
                    <th class="px-4 py-2 border">Total Sale Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($shops as $index => $shop)
                    <tr class="text-center hover:bg-gray-50">
                        <td class="px-4 py-2 border">
                            {{ $index + 1 }}
                        </td>

                        <td class="px-4 py-2 border font-semibold">
                            {{ $shop->shop_name }}
                        </td>

                        <td class="px-4 py-2 border text-green-600 font-bold">
                            ₹{{ number_format($shop->total_sale_amount, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3"
                            class="px-4 py-4 text-center text-gray-500">
                            No shop data found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


    </main>

</div>

</body>
</html>

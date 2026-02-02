@extends('layouts.vendor')

@section('title', 'My Products')

@section('content')

<div class="bg-white rounded-xl shadow-md p-6 w-full">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">My Products</h2>

        <a href="{{ route('show.product') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add Product
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Image</th>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Price</th>
                    <th class="px-4 py-3 text-left">Qty</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 class="h-14 w-14 rounded-lg object-cover">
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $product->name }}
                        </td>

                        <td class="px-4 py-3 text-gray-700">
                            ₹{{ $product->mrp }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $product->quantity }}
                        </td>

                        <td class="px-4 py-3">
                            @if($product->status == 1)
                                <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-center flex justify-center gap-2">
                            <a href="{{ route('product.edit', $product->id) }}"
                               class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('product.delete', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    onclick="return confirm('Delete product?')"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">
                            No products found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

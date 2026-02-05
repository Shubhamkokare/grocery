@extends('layouts.vendor')

@section('title', 'Add Product')

@section('content')

<div class="bg-gray-100 min-h-screen flex items-center justify-center px-4">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-2xl">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">
            ➕ Add New Product
        </h2>

        <form method="POST" action="{{ route('add.product') }}" enctype="multipart/form-data">
            @csrf

            <!-- Product Name -->
            <div class="mb-4">
                <label class="block font-medium">Product Name</label>
                <input type="text" name="name" required
                       class="w-full mt-1 p-3 border rounded-lg focus:ring focus:ring-indigo-300">
            </div>

            <!-- Image -->
            <div class="mb-4">
                <label class="block font-medium">Image</label>
                <input type="file" name="image" required
                       class="w-full mt-1 p-3 border rounded-lg">
            </div>
<div class="mb-4">
    <label class="block font-medium">Shop</label>
    <select name="shop_id" required
            class="w-full mt-1 p-3 border rounded-lg">
        <option value="">-- Select Shop --</option>
        @foreach($Shop as $shop)
            <option value="{{ $shop->id }}">
                {{ $shop->shop_name }}
            </option>
        @endforeach
    </select>
</div>


            <!-- Price + Quantity -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">MRP Price</label>
                    <input type="number" name="mrp_price" required
                           class="w-full mt-1 p-3 border rounded-lg">
                </div>

                <div>
                    <label class="block font-medium">Quantity</label>
                    <input type="number" name="quantity" required
                           class="w-full mt-1 p-3 border rounded-lg">
                </div>
            </div>

            <!-- Category -->
            <div class="mb-4">
                <label class="block font-medium">Category</label>
                <select name="category_id" required
                        class="w-full mt-1 p-3 border rounded-lg">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block font-medium">Description</label>
                <textarea name="description" rows="4"
                          class="w-full mt-1 p-3 border rounded-lg"></textarea>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700">
                Save Product
            </button>

        </form>
    </div>

</div>

@endsection

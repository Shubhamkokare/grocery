@extends('layouts.vendor')

@section('title', 'Orders')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow w-full max-w-2xl">

    <h2 class="text-2xl font-bold mb-6 text-center">✏️ Edit Product</h2>

    {{-- Show Validation Errors --}}
    @if ($errors->any())
        <div class="mb-4 text-red-500">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form method="POST"
          action="{{ route('product.update',$product->id) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Product Name -->
        <div class="mb-4">
            <label class="font-medium">Product Name</label>
            <input type="text" name="name"
                   value="{{ $product->name }}"
                   class="w-full p-3 border rounded">
        </div>

        <!-- Shop -->
        <div class="mb-4">
            <label class="font-medium">Shop</label>
            <input type="text" name="shop"
                   value="{{ $product->shop->shop_name }}"
                   class="w-full p-3 border rounded">
        </div>

        <!-- Price & Quantity -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="font-medium">MRP</label>
                <input type="number" name="mrp_price"
                       value="{{ $product->mrp }}"
                       class="w-full p-3 border rounded">
            </div>

            <div>
                <label class="font-medium">Quantity</label>
                <input type="number" name="quantity"
                       value="{{ $product->quantity }}"
                       class="w-full p-3 border rounded">
            </div>
        </div>

        <!-- Category -->
        <div class="mb-4">
            <label class="font-medium">Category</label>
            <select name="category_id" class="w-full p-3 border rounded">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        @selected($cat->id == $product->category_id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label class="font-medium">Description</label>
            <textarea name="description"
                      class="w-full p-3 border rounded"
                      rows="3">{{ $product->discription }}</textarea>
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label class="font-medium">Product Image</label>

            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     class="h-24 mb-2 rounded">
            @endif

            <input type="file" name="image"
                   class="w-full p-2 border rounded">
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded font-semibold hover:bg-indigo-700">
            Update Product
        </button>
    </form>

</div>

</body>
</html>
@endsection

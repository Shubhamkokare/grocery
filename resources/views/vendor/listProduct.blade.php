<!DOCTYPE html>
<html>
<head>
    <title>My Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-6">🛒 My Products</h2>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Image</th>
                <th class="p-2">Name</th>
                <th class="p-2">Price</th>
                <th class="p-2">Qty</th>
                <th class="p-2">Status</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr class="border-t">
                <td class="p-2">
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="h-16 w-16 rounded">
                </td>
                <td class="p-2">{{ $product->name }}</td>
                <td class="p-2">₹{{ $product->mrp }}</td>
                <td class="p-2">{{ $product->quantity }}</td>
                <td class="p-2">{{ $product->status }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('product.edit',$product->id) }}"
                       class="bg-blue-500 text-white px-3 py-1 rounded">Edit</a>

                    <form method="POST"
                          action="{{ route('product.delete',$product->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded"
                                onclick="return confirm('Delete product?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

</body>
</html>

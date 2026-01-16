@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach ($orders as $order)
    <h3>Order #{{ $order->id }}</h3>

    <p>Total: ₹{{ $order->total_amount }}</p>
    <p>Status: {{ $order->order_status }}</p>

    @if($order->order_status === 'placed')
        <form action="{{ route('vendor.order.pack', $order->id) }}" method="POST">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Mark as Packed
            </button>
        </form>
    @endif

    <table border="1" width="100%">
        <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>

        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>
                    <img src="{{ asset('uploads/' . $item->product->image) }}" width="50">
                </td>
                <td>₹{{ $item->price }}</td>
                <td>{{ $item->quantity }}</td>
                <td>₹{{ $item->total }}</td>
            </tr>
        @endforeach
    </table>
@endforeach

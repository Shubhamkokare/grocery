<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }
        th {
            background: #f3f3f3;
        }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
    </style>
</head>
<body>

<h2>Invoice</h2>

<p>
    <strong>Order ID:</strong> {{ $order->id }} <br>
    <strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }} <br>
    <strong>Customer:</strong> {{ $order->customer?->name }}
</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->orderItems as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td class="text-left">{{ $item->product?->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>₹{{ $item->price }}</td>
            <td>₹{{ $item->price * $item->quantity }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

<table>
    <tr>
        <td class="text-right"><strong>Subtotal:</strong></td>
        <td class="text-right">₹{{ $order->subtotal }}</td>
    </tr>
    <tr>
        <td class="text-right"><strong>GST:</strong></td>
        <td class="text-right">₹{{ $order->gst_amount }}</td>
    </tr>
    <tr>
        <td class="text-right"><strong>Delivery:</strong></td>
        <td class="text-right">₹{{ $order->delivery_charge }}</td>
    </tr>
    <tr>
        <td class="text-right"><strong>Total:</strong></td>
        <td class="text-right"><strong>₹{{ $order->total_amount }}</strong></td>
    </tr>
</table>

</body>
</html>

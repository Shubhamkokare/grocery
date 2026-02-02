<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Razorpay\Api\Api;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Order_items;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1'
    ]);

    $api = new Api(
        config('services.razorpay.key'),
        config('services.razorpay.secret')
    );

    $order = $api->order->create([
        'receipt'  => 'order_' . time(),
        'amount'   => $request->amount * 100,
        'currency' => 'INR'
    ]);
    
    return response()->json([
        'order_id' => $order['id'],
        'amount'   => $order['amount'],
        'key'      => config('services.razorpay.key')
    ]);
}

public function saveOrder(Request $request)
{
        $request->validate([
        'razorpay_payment_id' => 'required',
        'razorpay_order_id'   => 'required',
        'razorpay_signature'  => 'required',
        'address_id'          => 'required'
    ]);

    $customerId = session('customer_id');

    // 👉 Get cart
    $cartItems = Cart::where('customer_id', $customerId)->get();
    if ($cartItems->isEmpty()) {
        return response()->json(['error' => 'Cart empty'], 400);
    }

    $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item->product->mrp * $item->quantity;
    }

    $delivery = 40;
    $gst = round($subtotal * 0.05, 2);
    $total = $subtotal + $delivery + $gst;

    // 👉 Save Order
    $order = Order::create([
        'order_number'    => 'ORD' . time(),
        'customer_id'     => $customerId,
        'shop_id'         => $cartItems->first()->shop_id,
        'subtotal'        => $subtotal,
        'delivery_charge' => $delivery,
        'gst_amount'      => $gst,
        'total_amount'    => $total,
        'payment_method'  => 'razorpay',
        'payment_status'  => 'paid',
        'order_status'    => 'placed',
        'address_id'      => $request->address_id,
    ]);

    // 👉 Save Order Items
    foreach ($cartItems as $item) {
        Order_items::create([
            'order_id'   => $order->id,
            'product_id' => $item->product_id,
            'price'      => $item->product->mrp,
            'quantity'   => $item->quantity,
            'total'      => $item->product->mrp * $item->quantity,
        ]);
            Product::where('id', $item->product_id)
        ->decrement('quantity', $item->quantity);
    }
   

    // 👉 Clear cart
    Cart::where('customer_id', $customerId)->delete();

    return response()->json([
        'success' => true,
        'order_id' => $order->id
    ]);

}
}

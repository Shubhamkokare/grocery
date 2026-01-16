<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;


class AdminController extends Controller
{
public function assignDeliveryBoy(Request $request)
{
    Order::where('id', $request->order_id)->update([
        'delivery_boy_id' => $request->delivery_boy_id,
        'order_status' => 'out_for_delivery'
    ]);

    return back()->with('success', 'Delivery boy assigned');
}

}
<?php

namespace App\Http\Controllers;
use App\Filament\Resources\Shops\Schemas\ShopForm;
use App\Models\Order_items;
use App\Models\shop;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;


class VendorController extends Controller
{
    public function login()
    {
        return view('vendor.login');
    }
    public function sendOtp(Request $request)
    {
        $phone = $request->phone;

        // $otp = rand(100000, 999999);
        $otp = '999999';
        Session::put('vendor_otp', $otp);
        Session::put('vendor_phone', $phone);

        // SEND OTP USING WHATSAPP API
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://wpbot.in/api/whatsapp-web/send-message',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => array(
                'app_key' => 'dd3a4242-a3e2-4337-9cbd-5d0512783069',
                'auth_key' => 'Mtcba0mIr6nHjC3usAQr0RFkjs3OWJea2',
                'to' => '91' . $phone,
                'message' => "Your OTP is: $otp",
            ),
        ));

        curl_exec($curl);
        curl_close($curl);

        return response()->json(['status' => 'sent']);
    }

    public function verifyOtp(Request $request)
    {
        $otp = $request->input('otp');

        if (!$otp || $otp != Session::get('vendor_otp')) {
            return response()->json(['status' => 'error', 'msg' => 'OTP mismatch']);
        }

        $phone = Session::get('vendor_phone');

        if (!$phone) {
            return response()->json(['status' => 'error', 'msg' => 'Session expired']);
        }
        $vendor = Vendor::where('phone', $phone)->first();

        if (!$vendor) {
            $vendor = Vendor::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $phone,
            ]);
        }

        Session::put('vendor_id', $vendor->id);

        return response()->json([
            'status' => 'verified',
            'redirect' => route('vendor.dashboard')
        ]);

    }
    public function showregisterForm()
    {
        return view('vendor.register');
    }
    public function dashboard()
    {
        $vendor = \App\Models\Vendor::find(session('vendor_id'));
        $productCount = Product::where('vendor_id', $vendor->id)->count();
        $soldCount = Order_items::join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.vendor_id', $vendor->id)
            ->sum('order_items.quantity');
        $shops = shop::where('vendor_id', $vendor->id)->count();
        $revenue = Order::join('shops', 'shops.id', '=', 'order.shop_id')->where('shops.vendor_id', $vendor->id)->where('order.order_status', '!=', 'canceled')->sum('order.total_amount');
        $totalOrders = Order::join('shops', 'shops.id', '=', 'order.shop_id')->where('shops.vendor_id', $vendor->id)->where('order.order_status', '!=', 'canceled')->count();
        $pendingOrders = Order::join('shops', 'shops.id', '=', 'order.shop_id')->where('shops.vendor_id', $vendor->id)->where('order.order_status', '=', 'packed')->count();
        $DeliveredOrders = Order::join('shops', 'shops.id', '=', 'order.shop_id')->where('shops.vendor_id', $vendor->id)->where('order.order_status', '=', 'delivered')->count();
        $cancelledOrders = Order::join('shops', 'shops.id', '=', 'order.shop_id')->where('shops.vendor_id', $vendor->id)->where('order.order_status', '=', 'canceled')->count();
        return view('vendor.dashboard', compact('vendor', 'productCount', 'soldCount', 'shops', 'revenue', 'totalOrders', 'pendingOrders', 'DeliveredOrders', 'cancelledOrders'));
    }
    public function profile()
    {
        $vendor = \App\Models\Vendor::find(session('vendor_id'));

        return view('vendor.profile', compact('vendor'));
    }
    public function logout()
    {
        session()->forget(['vendor_id', 'vendor_phone']);

        return redirect()->route('vendor.login')->with('success', 'Logged out successfully');
    }
    public function account()
    {
        $vendorId = session::get('vendor_id');
        $phone = session('vendor_phone');
        $vendor = Vendor::where('phone', $phone)->first();

    $totalAmount = Order::join('shops', 'shops.id', '=', 'order.shop_id')
        ->where('shops.vendor_id', $vendorId)
        ->sum('order.total_amount'); 
                return view('vendor.account', compact('totalAmount', 'vendor'));
    }
    public function sale()
    {
        $vendorId = Session::get('vendor_id');
        $orders = Order::where('order_status', 'placed')
            ->whereHas('items.product', function ($query) use ($vendorId) {
                $query->where('vendor_id', $vendorId);
            })
            ->with(['items.product'])
            ->latest()
            ->get();
        $phone = session('vendor_phone');
        $vendor = Vendor::where('phone', $phone)->first();
        return view('vendor.sale', compact('orders', 'vendor'));
    }
    public function updateProfile(Request $request)
    {
        // Validate form input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required'
        ]);

        $vendor = \App\Models\Vendor::find(session('vendor_id'));

        if (!$vendor) {
            return redirect()->back()->with('error', 'Vendor not found.');
        }
        if ($vendor->phone == $request->phone) {
            // Update vendor data
            $vendor->name = $request->name;
            $vendor->email = $request->email;
            $vendor->phone = $request->phone;
            $vendor->save();

            // update session name so navbar shows updated info
            session(['vendor_name' => $vendor->name]);

            return redirect()->back()->with('success', 'Profile updated successfully!');
        }
        $otp = "999999";
        Session::put('vendor_otp', $otp);



        Session::put('pending_profile_update', [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);
        return redirect()->route('vendor.verify.phone')->with('success', 'OTP sent to your new mobile number');
        /*
          $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://wpbot.in/api/whatsapp-web/send-message',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => array(
                    'app_key' => 'dd3a4242-a3e2-4337-9cbd-5d0512783069',
                    'auth_key' => 'Mtcba0mIr6nHjC3usAQr0RFkjs3OWJea2',
                    'to' => '91' . $request->phone,
                    'message' => "Your OTP is: $otp",
                ),
            ));

            curl_exec($curl);
            curl_close($curl);

            return response()->json(['status' => 'sent']);
        */
    }
    public function markAsPacked(Order $order)
    {
        if ($order->order_status !== 'placed') {
            return back()->with('error', 'Order already processed');
        }

        $order->update([
            'order_status' => 'packed'
        ]);

        return back()->with('success', 'Order marked as packed');
    }



    public function saleproduct(Request $request)
    {
        $vendor = \App\Models\Vendor::find(session('vendor_id'));

        $productCount = Product::where('vendor_id', $vendor->id)->count();

        $query = Order_items::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(total) as total_amount')
        )
            ->whereHas('product', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            });

        // ✅ DATE FILTER
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $orderItems = $query
            ->groupBy('product_id')
            ->with('product')
            ->get();

        return view('vendor.salereport', compact(
            'vendor',
            'productCount',
            'orderItems'
        ));
    }

    public function ShopList(Request $request)
    {
        $vendor = Vendor::where('id', session('vendor_id'))->first();

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $shops = Shop::leftJoin('order', 'shops.id', '=', 'order.shop_id')
            ->where('shops.vendor_id', $vendor->id)
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(order.created_at)'), [
                    $startDate,
                    $endDate
                ]);
            })
            ->select(
                'shops.id',
                'shops.shop_name',
                DB::raw('COALESCE(SUM(order.total_amount), 0) as total_sale_amount')
            )
            ->groupBy('shops.id', 'shops.shop_name')
            ->get();

        return view('vendor.shoplist', compact(
            'vendor',
            'shops',
            'startDate',
            'endDate'
        ));
    }

}
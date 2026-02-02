<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order_items;
use Illuminate\Support\Facades\Session;
use App\Models\Vendor;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use App\Models\Customer;
use App\Models\Address;
class CustomerController extends Controller
{
    public function customerlogin()
     {
        return view('customer.auth.login');        
     }
     public function customerregister()
     {
        return view('customer.auth.register');        
     }
     public function sendOtp(Request $request)
    {
        $phone = $request->phone;

        // $otp = rand(100000, 999999);
        $otp = '999999';
        Session::put('customer_otp', $otp);
        Session::put('customer_phone', $phone);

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
        
        if (!$otp || $otp != Session::get('customer_otp')) {
            return response()->json(['status' => 'error', 'msg' => 'OTP mismatch']);
        }

        $phone = Session::get('customer_phone');

        if (!$phone) {
            return response()->json(['status' => 'error', 'msg' => 'Session expired']);
        }
        $customer = Customer::where('phone', $phone)->first();

        if (!$customer) {
            $custoemr = Customer::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
            ]);
        }

        Session::put('customer_id', $customer->id);

        return response()->json([
            'status' => 'verified',
            'redirect' => route('home')
        ]);

    }

    public function addAddress(Request $request)
    {
        
       $address= Address::create([
        'customer_id' => session('customer_id'),
        'address' => $request->address,
        'city' => $request->city,
        'pincode' => $request->pincode
    ]);
    }
    
public function customerlogout()
{
    Session::forget('customer_id');   // remove customer session
    Session::flush();                 // optional: clear all session

    return redirect('/')->with('success', 'Logged out successfully');
}
public function editProfile()
{
    $customer_id = Session::get('customer_id');
    $customer = Customer::find($customer_id);

    return view('customer.profile', compact('customer')); 
}
public function updateProfile(Request $request)
{
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $customer = Customer::find(Session::get('customer_id'));

    if (!$customer) {
        return redirect()->back()->withErrors('Customer not found');
    }

    $customer->update([
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
    ]);

    return redirect()->back()->with('success', 'Location updated successfully');
}


public function customerorders()
{
    $customer_id = Session::get('customer_id');

    $orders = Order::with(['items.product', 'shop'])
        ->where('customer_id', $customer_id)
        ->latest()
        ->get();

    return view('customer.orders', compact('orders'));
}

public function orderDeteles($id)
{
    $order = Order::with(['items.product', 'shop', 'address'])
        ->where('id', $id)
        ->firstOrFail();

    return view('customer.ordersDetels', compact('order'));
}

 public function editAddress(Request $request, $id)
{
    $address = Address::where('id', $id)
        ->where('customer_id', session('customer_id')) // security check
        ->firstOrFail();

    $address->update([
        'address' => $request->address,
        'city'    => $request->city,
        'pincode' => $request->pincode
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Address updated successfully'
    ]);
}
}

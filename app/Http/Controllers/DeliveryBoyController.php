<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery_boys;
use App\Models\Order;
use Illuminate\Support\Facades\Session;
use App\Models\Shop;



class DeliveryBoyController extends Controller
{
    // Show list
    public function index()
    {
        $deliveryBoys = Delivery_boys::latest()->get();
        return view('delivery_boys.list', compact('deliveryBoys'));
    }

    // Show add form
    public function create()
    {
        return view('delivery_boys.create');
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'number' => 'required|unique:delivery_boys,number',
        ]);

         Delivery_boys::create($request->all());
        
        return redirect()->route('deliveryboys.index')->with('success', 'Delivery boy added');
    }

    // Edit form
    public function edit($id)
    {
        $deliveryBoy = Delivery_boys::findOrFail($id);
        return view('delivery_boys.edit', compact('deliveryBoy'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $deliveryBoy = Delivery_boys::findOrFail($id);

        $deliveryBoy->update($request->all());

        return redirect()->route('deliveryboys.index')->with('success', 'Delivery boy updated');
    }
    public function myOrders(Request $request)
{
    $deliveryBoyId = auth()->id(); // or session

    $orders = Order::where('delivery_boy_id', $deliveryBoyId)
        ->whereIn('order_status', ['out_for_delivery', 'picked'])
        ->get();

    return response()->json($orders);
}
public function updateStatus(Request $request)
{
    Order::where('id', $request->order_id)->update([
        'order_status' =>  'picked']);
    
    return response()->json(['success' => true]);
}
  public function login()
    {
        return view(view: 'delivery_boys.login');
    }
    public function showregisterForm()
    {
        return view('delivery_boys.register');
    }
    public function sendOtp(Request $request)
    {
        $phone = $request->phone;

        // $otp = rand(100000, 999999);
        $otp = '999999';
        Session::put('delivery_boy_otp', $otp);
        Session::put('delivery_boy_phone', $phone);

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
        
        if (!$otp || $otp != Session::get('delivery_boy_otp')) {
            return response()->json(['status' => 'error', 'msg' => 'OTP mismatch']);
        }

        $phone = Session::get('delivery_boy_phone');

        if (!$phone) {
            return response()->json(['status' => 'error', 'msg' => 'Session expired']);
        }
        $delivery_boy = Delivery_boys::where('phone', $phone)->first();

        if (!$delivery_boy) {
            $delivery_boy = Delivery_boys::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $phone,
            ]);
        }

        Session::put('delivery_boy_id', $delivery_boy->id);

        return response()->json([
            'status' => 'verified',
            'redirect' => route('delivery_boys.dashboard')
        ]);

    }
public function logout()
    {
        session()->forget(['delivery_boy_id', 'delivery_boy_phone']);

        return redirect()->route('delivery_boys.login')->with('success', 'Logged out successfully');
    }

    public function dashboard()
{
    $deliveryBoyId = session('delivery_boy_id');

    $deliveryBoy = Delivery_boys::findOrFail($deliveryBoyId);

    $assignedOrders = Order::with('shop')
        ->where('delivery_boy_id', $deliveryBoyId)
        ->whereIn('order_status', ['assigned', 'picked', 'placed'])
        ->get();

    $completedOrders = Order::with('shop')
        ->where('delivery_boy_id', $deliveryBoyId)
        ->where('order_status', 'delivered')
        ->get();

    return view('delivery_boys.dashboard', compact(
        'deliveryBoy',
        'assignedOrders',
        'completedOrders'
    ));
}


}

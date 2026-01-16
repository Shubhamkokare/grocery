<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use App\Models\Customer;
use App\Models\Shop;

 class HomeController extends Controller
 {
    public function index()
    {
        
        $productCategory= Category::all();
        $Shop= Shop::all();
        $Customer_id=session::get('customer_id');
        $Customer =Customer::where('id',$Customer_id)->first();
        return view('welcome' ,compact('productCategory','Shop','Customer'));
    }
 }
<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Shop;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index()
    {
        $customerId = Session::get('customer_id');
        $customer = Customer::find($customerId);

        $allowedShopIds = [];

        // If customer location exists → zone logic
        if ($customer && $customer->latitude && $customer->longitude) {

            $zones = Zone::whereNotNull('polygon')->get();

            foreach ($zones as $zone) {
                if (pointInPolygon(
                    ['lat' => $customer->latitude, 'lng' => $customer->longitude],
                    $zone->polygon
                )) {
                    $allowedShopIds[] = $zone->shop_id;
                }
            }

            $shops = Shop::whereIn('id', $allowedShopIds)->get();

            $productCategory = Category::join('products', 'category.id', '=', 'products.category_id')
                ->whereIn('products.shop_id', $allowedShopIds)
                ->select('category.*')
                ->distinct()
                ->get();

        } else {
            // fallback (no location)
            $shops = Shop::all();
            $productCategory = Category::all();
        }
        

        return view('welcome', [
            'Customer' => $customer,
            'Shop' => $shops,
            'productCategory' => $productCategory,
        ]);
    }
}

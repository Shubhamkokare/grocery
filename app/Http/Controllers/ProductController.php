<?php
namespace App\Http\Controllers;
use App\Filament\Resources\Shops\Schemas\ShopForm;
use App\Models\Customer;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\Product;
use App\Models\shop;
use App\Models\Cart;
use App\Models\Address;
use App\Models\Order;
use App\Models\Order_items;


use Illuminate\Support\Facades\Storage;


class ProductController extends Controller                                
{
public function ShowProduct()
{
    $categories= Category::all();
    $vendor =Vendor::where('phone',session('vendor_phone'))->first();
   return view('vendor.addproduct',compact('categories','vendor'));
}
public function AddProduct(Request $request)
{
         $request->validate([
            'name'        => 'required|string|max:255',
            'shop'        => 'required|string|max:255',
            'mrp_price'   => 'required|numeric',
            'quantity'    => 'required|numeric',
            'category_id' => 'required|exists:category,id',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
                $phone = Session::get('vendor_phone');
                $vendor= Vendor::where('phone',$phone)->first();
                $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }

        Product::create([
            'name'        => $request->name,
            'shop'        => $request->shop,
            'mrp'         => $request->mrp_price,
            'quantity'    => $request->quantity,
            'category_id' => $request->category_id,
            'discription' => $request->description,
            'vendor_id'   =>  $vendor->id,
        'image'       => $imagePath,    
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
   }
   public function productList()
   {
            $phone = Session::get('vendor_phone');
        $vendor = Vendor::where('phone', $phone)->firstOrFail();
        $products = Product::where('vendor_id', $vendor->id)->latest()->get();
    return view('vendor.listproduct', compact('products','vendor'));
   }
   public function editProduct($id)
   {
        $product = Product::findOrFail($id);
        $categories = Category::all();
 $phone = Session::get('vendor_phone');
        $vendor = Vendor::where('phone', $phone)->firstOrFail();
        return view('vendor.editProduct', compact('product', 'categories','vendor'));

   }
       public function DeleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->back()->with('success', 'Product deleted!');
    }
 public function update(Request $request, $id)
{
    // ✅ VALIDATION
    $request->validate([
        'name'        => 'required|string|max:255',
        'shop'        => 'required|string|max:255',
        'mrp_price'   => 'required|numeric',
        'quantity'    => 'required|numeric',
        'category_id' => 'required|exists:category,id',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);


    // ✅ FIND PRODUCT
    $product = Product::findOrFail($id);

    // ✅ DATA ARRAY
    $data = [
        'name'        => $request->name,
        'shop'        => $request->shop,
        'mrp'         => $request->mrp_price,
        'quantity'    => $request->quantity,
        'category_id' => $request->category_id,
        'discription' => $request->description,
    ];

    // ✅ IMAGE UPDATE
    if ($request->hasFile('image')) {

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $data['image'] = $request->file('image')->store('products', 'public');
    }

    // ✅ UPDATE QUERY (THIS LINE UPDATES DB)
    $product->update($data);

    return redirect()
        ->route('product.list') // or ->back()
        ->with('success', 'Product updated successfully!');
}
public function showProducts($id)
{
    $category = Category::findOrFail($id);
    $products = Product::with('shop')
        ->where('category_id', $id)
        ->get();

    return view('products', compact('products', 'category'));
}
public function shopCategoryProducts($shop_id, $category_id)
{
    $products = Product::where('shop_id', $shop_id)
        ->where('category_id', $category_id)
        ->get();

    $shop = Shop::findOrFail($shop_id);
    $category = Category::findOrFail($category_id);

    return view('shop-category-products', compact(
        'products', 'shop', 'category'
    ));
}
public function addToCart(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
    ]);

    $customer_id = session('customer_id');
    $product = Product::findOrFail($request->product_id);

    $existingCart = Cart::where('customer_id', $customer_id)->first();

    if ($existingCart && $existingCart->shop_id != $product->shop_id) {
        return response()->json([
            'status'  => 'different_shop',
            'message' => 'Your cart contains items from another shop. Clear cart to continue.'
        ]); // ⬅️ DO NOT use 409
    }

    Cart::create([
        'product_id'  => $product->id,
        'quantity'    => 1,
        'shop_id'     => $product->shop_id,
        'customer_id' => $customer_id,
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => 'Item added to cart'
    ]);
}

 public function clearCartAndAdd(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
    ]);

    $customer_id = session('customer_id');
    $product = Product::findOrFail($request->product_id);

    // 🧹 Clear old cart
    Cart::where('customer_id', $customer_id)->delete();

    // ➕ Add new item
    Cart::create([
        'product_id'  => $product->id,
        'shop_id'     => $product->shop_id,
        'customer_id' => $customer_id,
        'quantity'    => 1,
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => 'Cart cleared and item added'
    ]);
}
public function showCart()
{
    $customer_id = session('customer_id');
    $customer = Customer::where('id',$customer_id)->first();
    $cart = Cart::with('product')
        ->where('customer_id', $customer_id)
        ->get();
   $addresses = Address::where('customer_id',$customer_id)->get();
    return view('cart', compact('cart','customer','addresses'));
}

 public function updateCartQty(Request $request)
{
    $cart = Cart::findOrFail($request->cart_id);
    $product = $cart->product; // Cart → Product relation

    if ($request->action === 'increase') {

        // ✅ Stock check
        if ($cart->quantity < $product->quantity) {
            $cart->quantity += 1;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Only '.$product->quantity.' items available'
            ]);
        }

    } elseif ($request->action === 'decrease') {

        // ✅ Minimum quantity = 1
        if ($cart->quantity > 1) {
            $cart->quantity -= 1;
        }
    }

    // ✅ SAVE CHANGES (VERY IMPORTANT)
    $cart->save();

    return response()->json([
        'success' => true,
        'quantity' => $cart->quantity
    ]);
}
 public function orderDetails($id)
 {
    $order = Order::with('items.product')->findOrFail($id);

    return view('customer.ordersDetels', compact('order'));
 }
 public function orderCancel($id)
 {
    $order = Order::findOrFail($id);
    $order->order_status ='canceled';
    $order->save();
   foreach($order->items as $item)
    {
        $product_id =$item->product_id;
        $quantity = $item->quantity;
        $product = Product::find($product_id);
        $product->quantity+=$quantity;
        $product->save();
    }
    return redirect()->back()->with('success','order canceled successfully');
    }    
 }
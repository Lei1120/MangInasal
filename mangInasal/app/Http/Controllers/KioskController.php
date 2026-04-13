<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KioskController extends Controller
{

public function welcome()
{
    return view('kiosk.welcome');
}
    public function index()
    {
        $products = Product::with('category')->where('is_available', true)->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('kiosk.index', compact('products', 'categories'));
    }

    public function getMenu(Request $request)
    {
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->where('products.is_available', 1)
            ->get();
        
        if ($request->category && $request->category !== 'all') {
            $products = $products->filter(function($product) use ($request) {
                return $product->category_name === $request->category;
            })->values();
        }
        
        $formatted = [];
        foreach ($products as $product) {
            $formatted[] = [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description ?? 'Delicious Mang Inasal meal',
                'price' => (float)$product->price,
                'image' => $product->image,
                'category' => $product->category_name ?? 'Uncategorized',
            ];
        }
        
        return response()->json($formatted);
    }

    public function getCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $count = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }
        
        return response()->json([
            'cart' => array_values($cart),
            'total' => $total,
            'total_formatted' => '₱' . number_format($total, 2),
            'count' => $count
        ]);
    }

    public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $product = Product::find($request->product_id);
        
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }
        
        if (isset($cart[$request->product_id])) {
            $cart[$request->product_id]['quantity']++;
        } else {
            $cart[$request->product_id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float)$product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }
        
        session()->put('cart', $cart);
        
        $total = 0;
        $count = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'message' => $product->name . ' added to cart!',
            'cart_count' => $count,
            'cart_total' => '₱' . number_format($total, 2)
        ]);
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if ($request->quantity <= 0) {
            unset($cart[$request->product_id]);
        } else {
            $cart[$request->product_id]['quantity'] = $request->quantity;
        }
        
        session()->put('cart', $cart);
        
        $total = 0;
        $count = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'cart_count' => $count,
            'cart_total' => '₱' . number_format($total, 2)
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);
        
        $total = 0;
        $count = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'cart_count' => $count,
            'cart_total' => '₱' . number_format($total, 2)
        ]);
    }

    public function clearCart()
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect('/kiosk')->with('error', 'Cart is empty');
        }
        
        if ($request->isMethod('get')) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            return view('kiosk.checkout-form', compact('cart', 'total'));
        }
        
        DB::beginTransaction();
        try {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $orderId = DB::table('orders')->insertGetId([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name ?? Auth::user()->name,
                'total_amount' => $total,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            foreach ($cart as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            session()->forget('cart');
            DB::commit();
            
            $order = DB::table('orders')->where('id', $orderId)->first();
            $order->items = DB::table('order_items')->where('order_id', $orderId)->get();
            
            foreach ($order->items as $item) {
                $product = DB::table('products')->where('id', $item->product_id)->first();
                $item->product_name = $product ? $product->name : 'Product';
            }
            
            return view('kiosk.receipt', compact('order'));
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect('/kiosk')->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }
}
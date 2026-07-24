<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    
    public function index()
    {
        if (Auth::check()) {
            
            $cart = Cart::with('items.product')->firstOrCreate(['user_id' => Auth::id()]);
            return view('cart.index', compact('cart'));
        }
        return redirect()->route('login')->with('error', 'Please login to view your cart.');
    }

    
    public function add(Request $request, $productId)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $product = Product::findOrFail($productId);
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $quantity = $request->input('quantity', 1);

        
        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $product->id)
                            ->first();

        if ($cartItem) {
            
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Product added to cart!', 'cart_qty' => CartItem::where('cart_id', $cart->id)->sum('quantity')]);
    }

    
    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cartItem->delete();
        
        return back()->with('success', 'Product removed from cart.');
    }
}
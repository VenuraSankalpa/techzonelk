<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    
    public function checkout()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout', compact('cart'));
    }

    
    public function placeOrder(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'phone' => 'required|string',
            'payment_method' => 'required|in:cash,card',
        ]);

        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        //Total Amount
        $totalAmount = 0;
        foreach ($cart->items as $item) {
            $totalAmount += $item->product->price * $item->quantity;
        }

        
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(uniqid()), 
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'shipping_address' => $request->address . ' | Phone: ' . $request->phone,
        ]);

        
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price, 
            ]);
        }

        
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'status' => $request->payment_method == 'cash' ? 'pending' : 'completed',
        ]);

        
        $cart->items()->delete();

        return redirect()->route('my-orders')->with('success', 'Order Placed Successfully!');
    }

    
    public function myOrders()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
        return view('my-orders', compact('orders'));
    }

    
    public function invoice(Order $order)
    {
        
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $order->load('items.product', 'payment');
        return view('invoice', compact('order'));
    }
}
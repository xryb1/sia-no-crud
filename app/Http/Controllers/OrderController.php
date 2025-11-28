<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    /**
     * Show checkout page
     */
    public function checkout()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->stock >= $quantity && $product->status === 'active') {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Some items are no longer available');
        }

        return view('shop.checkout', compact('cartItems', 'total'));
    }

    /**
     * Process the checkout and create order
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $cart = session('cart', []);
        $total = 0;

        // Verify items are still available and calculate total
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $quantity || $product->status !== 'active') {
                return back()->with('error', 'Some items are no longer available. Please review your cart.');
            }
            $total += $product->price * $quantity;
        }

        try {
            DB::beginTransaction();

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total' => $total,
                'customer_info' => [
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                ]
            ]);

            // Create order items and update stock
            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price
                ]);

                // Update stock
                $product->decrement('stock', $quantity);
            }

            DB::commit();

            // Clear cart after successful order
            session()->forget('cart');

            // For demo purposes, mark as paid immediately
            // In real implementation, integrate with Stripe here
            $order->update(['status' => 'paid']);

            return redirect()->route('order.success', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to process order. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show order success page
     */
    public function success(Order $order)
    {
        // Ensure user can only view their own order
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('shop.order-success', compact('order'));
    }

    /**
     * Show user's order history
     */
    public function userOrders()
    {
        $orders = Auth::user()->orders()
            ->with(['items.product'])
            ->latest()
            ->paginate(10);

        return view('shop.user-orders', compact('orders'));
    }
}
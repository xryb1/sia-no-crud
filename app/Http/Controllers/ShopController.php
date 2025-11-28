<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Routing\Controller;

class ShopController extends Controller
{
    /**
     * Display the homepage with featured products
     */
    public function home()
    {
        $featuredProducts = Product::active()
            ->inStock()
            ->latest()
            ->take(8)
            ->get();

        return view('welcome', compact('featuredProducts'));
    }

    /**
     * Display all products with optional filtering
     */
    public function products(Request $request)
    {
        $query = Product::active()->inStock();
        
        // Search functionality
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by minimum price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter by maximum price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sorting
        switch ($request->sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->appends($request->query());
        
        return view('shop.products', compact('products'));
    }

    /**
     * Display single product detail page
     */
    public function productDetail(Product $product)
    {
        // Only show active products with stock
        if ($product->status !== 'active' || $product->stock < 0) {
            abort(404);
        }

        $relatedProducts = Product::where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->take(4)
            ->get();

        return view('shop.product-detail', compact('product', 'relatedProducts'));
    }

    /**
     * Display shopping cart
     */
    public function cart()
    {
        $cart = session('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $item = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $cartItems[] = $item;
                $total += $item['subtotal'];
            }
        }

        return view('shop.cart', compact('cartItems', 'total'));
    }

    /**
     * Add product to cart
     */
    public function addToCart(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if (!$product->isInStock()) {
            return back()->with('error', 'Product is out of stock');
        }

        $cart = session('cart', []);
        $currentQty = $cart[$product->id] ?? 0;
        
        if ($currentQty + $request->quantity > $product->stock) {
            return back()->with('error', 'Not enough stock available. Maximum available: ' . $product->stock);
        }

        $cart[$product->id] = $currentQty + $request->quantity;
        session(['cart' => $cart]);

        return back()->with('success', 'Product added to cart successfully');
    }

    /**
     * Update cart quantities
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:0'
        ]);

        $cart = session('cart', []);
        
        foreach ($request->quantities as $productId => $quantity) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $product = Product::find($productId);
                if ($product && $product->stock >= $quantity) {
                    $cart[$productId] = $quantity;
                }
            }
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Cart updated successfully');
    }

    /**
     * Remove product from cart
     */
    public function removeFromCart(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Product removed from cart');
    }
}
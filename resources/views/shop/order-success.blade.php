@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <!-- Success Message -->
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-12 h-12 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Confirmed!</h1>
        <p class="text-gray-600">Thank you for your purchase. Your order has been successfully placed.</p>
    </div>

    <!-- Order Details -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold">Order Details</h2>
                <div class="text-right">
                    <div class="text-sm text-gray-600">Order Number</div>
                    <div class="font-semibold text-lg">#{{ $order->id }}</div>
                </div>
            </div>
        </div>

        <div class="p-6">
            <!-- Order Status -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Order Placed</h3>
                    <p class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y H:i') }}</p>
                </div>
                
                <div class="text-center">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Processing</h3>
                    <p class="text-sm text-gray-600">Your order is being prepared</p>
                </div>
                
                <div class="text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                            <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Delivery</h3>
                    <p class="text-sm text-gray-600">To be delivered soon</p>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-semibold mb-3">Shipping Information</h3>
                    <div class="text-gray-700">
                        <p class="font-medium">{{ $order->customer_info['name'] }}</p>
                        <p>{{ $order->customer_info['address'] }}</p>
                        <p>{{ $order->customer_info['phone'] }}</p>
                        <p>{{ $order->customer_info['email'] }}</p>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-3">Order Summary</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order Status:</span>
                            <span class="font-medium capitalize">{{ str_replace('_', ' ', $order->status) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Status:</span>
                            <span class="font-medium {{ $order->isPaid() ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $order->isPaid() ? 'Paid' : 'Pending' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order Date:</span>
                            <span class="font-medium">{{ $order->created_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Order Items</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border border-gray-300 px-4 py-3 text-left">Product</th>
                                <th class="border border-gray-300 px-4 py-3 text-left">Price</th>
                                <th class="border border-gray-300 px-4 py-3 text-left">Quantity</th>
                                <th class="border border-gray-300 px-4 py-3 text-left">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="border border-gray-300 px-4 py-3">
                                        <div class="flex items-center">
                                            @if($item->product->image)
                                                <img src="{{ Storage::url($item->product->image) }}" 
                                                     alt="{{ $item->product->name }}"
                                                     class="w-12 h-12 object-cover rounded mr-3">
                                            @endif
                                            <div>
                                                <div class="font-medium">{{ $item->product->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        ${{ number_format($item->price, 2) }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-3 font-medium">
                                        ${{ number_format($item->subtotal, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50">
                                <td colspan="3" class="border border-gray-300 px-4 py-3 text-right font-semibold">
                                    Total:
                                </td>
                                <td class="border border-gray-300 px-4 py-3 font-bold text-lg text-blue-600">
                                    ${{ $order->formatted_total }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-8 flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('orders.user') }}" 
                   class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 text-center font-semibold">
                    View All Orders
                </a>
                <a href="{{ route('products') }}" 
                   class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 text-center font-semibold">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
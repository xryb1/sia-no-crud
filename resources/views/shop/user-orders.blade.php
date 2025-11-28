@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">My Orders</h1>
        <a href="{{ route('products') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Continue Shopping
        </a>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold">Order #{{ $order->id }}</h3>
                                <p class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-blue-600">
                                    ${{ $order->formatted_total }}
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <!-- Order Items -->
                        <div class="space-y-4 mb-6">
                            @foreach($order->items->take(3) as $item)
                                <div class="flex items-center space-x-4">
                                    @if($item->product->image)
                                        <img src="{{ Storage::url($item->product->image) }}" 
                                             alt="{{ $item->product->name }}"
                                             class="w-16 h-16 object-cover rounded">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                            <span class="text-gray-400 text-xs">No Image</span>
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ $item->product->name }}</h4>
                                        <p class="text-sm text-gray-600">
                                            Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}
                                        </p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <div class="font-semibold">${{ $item->formatted_subtotal }}</div>
                                    </div>
                                </div>
                                
                                @if($loop->index === 2 && $order->items->count() > 3)
                                    <div class="text-center text-sm text-gray-500 py-2">
                                        +{{ $order->items->count() - 3 }} more items
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Customer Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2">Shipping Address</h4>
                                <div class="text-gray-600 text-sm">
                                    <p>{{ $order->customer_info['name'] }}</p>
                                    <p>{{ $order->customer_info['address'] }}</p>
                                    <p>{{ $order->customer_info['phone'] }}</p>
                                    <p>{{ $order->customer_info['email'] }}</p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2">Order Details</h4>
                                <div class="space-y-1 text-sm text-gray-600">
                                    <p>Items: {{ $order->items->count() }}</p>
                                    <p>Payment: {{ $order->isPaid() ? 'Paid' : 'Pending' }}</p>
                                    <p>Status: {{ ucfirst($order->status) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                            <button onclick="toggleOrderDetails({{ $order->id }})" 
                                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 text-sm">
                                View Details
                            </button>
                            
                            @if($order->status === 'pending')
                                <button class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded text-sm" disabled>
                                    Processing
                                </button>
                            @elseif($order->status === 'shipped')
                                <button class="bg-blue-100 text-blue-700 px-4 py-2 rounded text-sm" disabled>
                                    Shipped
                                </button>
                            @elseif($order->status === 'delivered')
                                <button class="bg-green-100 text-green-700 px-4 py-2 rounded text-sm" disabled>
                                    Delivered
                                </button>
                            @endif
                            
                            <a href="#" class="bg-gray-100 text-gray-700 px-4 py-2 rounded hover:bg-gray-200 text-sm">
                                Download Receipt
                            </a>
                        </div>

                        <!-- Hidden Details -->
                        <div id="order-details-{{ $order->id }}" class="hidden mt-6 pt-6 border-t">
                            <h4 class="font-semibold mb-4">Complete Order Details</h4>
                            
                            <!-- Full Order Items Table -->
                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse border border-gray-300">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th class="border border-gray-300 px-4 py-2 text-left">Product</th>
                                            <th class="border border-gray-300 px-4 py-2 text-left">Price</th>
                                            <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                            <th class="border border-gray-300 px-4 py-2 text-left">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr>
                                                <td class="border border-gray-300 px-4 py-2">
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
                                                <td class="border border-gray-300 px-4 py-2">
                                                    ${{ number_format($item->price, 2) }}
                                                </td>
                                                <td class="border border-gray-300 px-4 py-2">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td class="border border-gray-300 px-4 py-2 font-medium">
                                                    ${{ number_format($item->subtotal, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-gray-50">
                                            <td colspan="3" class="border border-gray-300 px-4 py-2 text-right font-semibold">
                                                Total:
                                            </td>
                                            <td class="border border-gray-300 px-4 py-2 font-bold text-blue-600">
                                                ${{ $order->formatted_total }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">
                No orders yet
            </h2>
            <p class="text-gray-600 mb-6">
                You haven't placed any orders yet. Start shopping to see your orders here.
            </p>
            <a href="{{ route('products') }}" 
               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                Start Shopping
            </a>
        </div>
    @endif
</div>

<script>
function toggleOrderDetails(orderId) {
    const details = document.getElementById(`order-details-${orderId}`);
    if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
    } else {
        details.classList.add('hidden');
    }
}
</script>
@endsection
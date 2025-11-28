<?php $__env->startSection('title', 'Shopping Cart'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto py-8 px-4">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    <?php if(count($cartItems) > 0): ?>
        <form action="<?php echo e(route('cart.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Product
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Price
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Quantity
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Subtotal
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <?php if($item['product']->image): ?>
                                            <img class="h-16 w-16 rounded object-cover mr-4" 
                                                 src="<?php echo e(Storage::url($item['product']->image)); ?>" 
                                                 alt="<?php echo e($item['product']->name); ?>">
                                        <?php endif; ?>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                <a href="<?php echo e(route('product.detail', $item['product'])); ?>" 
                                                   class="hover:text-blue-600">
                                                    <?php echo e($item['product']->name); ?>

                                                </a>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Stock: <?php echo e($item['product']->stock); ?>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    $<?php echo e(number_format($item['product']->price, 2)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="number" 
                                           name="quantities[<?php echo e($item['product']->id); ?>]" 
                                           value="<?php echo e($item['quantity']); ?>" 
                                           min="0" 
                                           max="<?php echo e($item['product']->stock); ?>"
                                           class="w-20 border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    $<?php echo e(number_format($item['subtotal'], 2)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <form method="POST" 
                                          action="<?php echo e(route('cart.remove', $item['product'])); ?>" 
                                          class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Are you sure you want to remove this item?')">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold">Cart Summary</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="font-semibold">$<?php echo e(number_format($total, 2)); ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="text-gray-600">Shipping:</span>
                        <span class="font-semibold">Free</span>
                    </div>
                    
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Total:</span>
                        <span class="text-blue-600">$<?php echo e(number_format($total, 2)); ?></span>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <button type="submit" 
                            class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                        Update Cart
                    </button>
                    
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('checkout')); ?>" 
                           class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold text-center">
                            Proceed to Checkout
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>?redirect=<?php echo e(url()->current()); ?>" 
                           class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold text-center">
                            Login to Checkout
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Continue Shopping -->
        <div class="mt-8 text-center">
            <a href="<?php echo e(route('products')); ?>" 
               class="text-blue-600 hover:text-blue-800 font-medium">
                ← Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">
                Your cart is empty
            </h2>
            <p class="text-gray-600 mb-6">
                Looks like you haven't added any items to your cart yet.
            </p>
            <a href="<?php echo e(route('products')); ?>" 
               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                Start Shopping
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\admin\Downloads\ecommerce-store (1)\ecommerce-store\resources\views/shop/cart.blade.php ENDPATH**/ ?>
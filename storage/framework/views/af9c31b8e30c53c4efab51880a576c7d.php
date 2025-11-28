<?php $__env->startSection('title', 'Welcome to Our Store'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto text-center px-4">
        <h1 class="text-5xl font-bold mb-6">
            Welcome to Our Store
        </h1>
        <p class="text-xl mb-8">
            Discover amazing products at unbeatable prices
        </p>
        <a href="<?php echo e(route('products')); ?>" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
            Shop Now
        </a>
    </div>
</div>

<!-- Featured Products -->
<div class="max-w-7xl mx-auto py-16 px-4">
    <h2 class="text-3xl font-bold text-center mb-12">
        Featured Products
    </h2>
    
    <?php if($featuredProducts->count() > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(Storage::url($product->image)); ?>" 
                             alt="<?php echo e($product->name); ?>"
                             class="w-full h-48 object-cover">
                    <?php else: ?>
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">No Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2"><?php echo e(Str::limit($product->name, 30)); ?></h3>
                        <p class="text-gray-600 mb-4 line-clamp-2"><?php echo e(Str::limit($product->description, 80)); ?></p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-blue-600">$<?php echo e(number_format($product->price, 2)); ?></span>
                            <div class="text-sm text-gray-500 mb-2">
                                Stock: <?php echo e($product->stock); ?>

                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo e(route('product.detail', $product)); ?>" 
                               class="text-blue-600 hover:text-blue-800 mr-4">
                                View Details
                            </a>
                            <?php if($product->isInStock()): ?>
                                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" 
                                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                        Add to Cart
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-red-600 font-semibold">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?php echo e(route('products')); ?>" 
               class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                View All Products
            </a>
        </div>
    <?php else: ?>
        <div class="text-center py-12">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">
                No products available at the moment
            </h2>
            <p class="text-gray-600">Please check back later!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Features Section -->
<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Easy Shopping</h3>
                <p class="text-gray-600">Browse and add products to your cart with just a few clicks</p>
            </div>
            
            <div>
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Secure Checkout</h3>
                <p class="text-gray-600">Your payment information is always protected and secure</p>
            </div>
            
            <div>
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Fast Delivery</h3>
                <p class="text-gray-600">Quick and reliable delivery to your doorstep</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\admin\Downloads\ecommerce-store (1)\ecommerce-store\resources\views/welcome.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'All Products'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">All Products</h1>
        <div class="text-gray-600">
            Showing <?php echo e($products->firstItem() ?? 0); ?> to <?php echo e($products->lastItem() ?? 0); ?> of <?php echo e($products->total()); ?> results
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="<?php echo e(route('products')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="<?php echo e(request('search')); ?>" 
                       placeholder="Search products..."
                       class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Price Range -->
            <div>
                <label for="min_price" class="block text-sm font-medium text-gray-700 mb-2">Min Price</label>
                <input type="number" 
                       id="min_price" 
                       name="min_price" 
                       value="<?php echo e(request('min_price')); ?>" 
                       placeholder="0"
                       step="0.01"
                       class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="max_price" class="block text-sm font-medium text-gray-700 mb-2">Max Price</label>
                <input type="number" 
                       id="max_price" 
                       name="max_price" 
                       value="<?php echo e(request('max_price')); ?>" 
                       placeholder="1000"
                       step="0.01"
                       class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Sort -->
            <div>
                <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                <select id="sort" 
                        name="sort" 
                        class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Default</option>
                    <option value="newest" <?php echo e(request('sort') === 'newest' ? 'selected' : ''); ?>>Newest First</option>
                    <option value="price_low" <?php echo e(request('sort') === 'price_low' ? 'selected' : ''); ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo e(request('sort') === 'price_high' ? 'selected' : ''); ?>>Price: High to Low</option>
                </select>
            </div>

            <div class="md:col-span-4 flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Filter
                </button>
                <a href="<?php echo e(route('products')); ?>" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <?php if($products->count() > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                        <h3 class="text-lg font-semibold mb-2">
                            <a href="<?php echo e(route('product.detail', $product)); ?>" 
                               class="text-gray-900 hover:text-blue-600">
                                <?php echo e(Str::limit($product->name, 35)); ?>

                            </a>
                        </h3>
                        
                        <p class="text-gray-600 mb-3 line-clamp-2 text-sm">
                            <?php echo e(Str::limit($product->description, 80)); ?>

                        </p>
                        
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xl font-bold text-blue-600">
                                $<?php echo e(number_format($product->price, 2)); ?>

                            </span>
                            <span class="text-sm text-gray-500">
                                Stock: <?php echo e($product->stock); ?>

                            </span>
                        </div>
                        
                        <div class="text-xs text-gray-400 mb-3">
                            Status: <span class="<?php echo e($product->status === 'active' ? 'text-green-600' : 'text-red-600'); ?>">
                                <?php echo e(ucfirst($product->status)); ?>

                            </span>
                        </div>
                        
                        <div class="flex space-x-2">
                            <a href="<?php echo e(route('product.detail', $product)); ?>" 
                               class="flex-1 bg-gray-200 text-gray-700 px-3 py-2 rounded text-center text-sm hover:bg-gray-300">
                                View Details
                            </a>
                            <?php if($product->isInStock()): ?>
                                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="flex-1">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" 
                                            class="w-full bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">
                                        Add to Cart
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="flex-1 bg-red-100 text-red-700 px-3 py-2 rounded text-sm text-center">
                                    Out of Stock
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            <?php echo e($products->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2L3 7v11a1 1 0 001 1h3v-2H5a2 2 0 00-2 2v2h10v-2a2 2 0 00-2-2h-1V8l7-5z" clip-rule="evenodd"/>
                </svg>
            </div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">No products found</h2>
            <p class="text-gray-600 mb-6">Try adjusting your search criteria or browse all products.</p>
            <a href="<?php echo e(route('products')); ?>" 
               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Browse All Products
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\admin\Downloads\ecommerce-store (1)\ecommerce-store\resources\views/shop/products.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Ecommerce Store'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="<?php echo e(route('home')); ?>" class="text-2xl font-bold text-blue-600">
                        Ecommerce Store
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="<?php echo e(route('products')); ?>" class="text-gray-700 hover:text-blue-600">
                        Products
                    </a>
                    <a href="<?php echo e(route('cart')); ?>" class="text-gray-700 hover:text-blue-600">
                        Cart (<?php echo e(count(session('cart', []))); ?>)
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('orders.user')); ?>" class="text-gray-700 hover:text-blue-600">
                            My Orders
                        </a>
                        <?php if(Auth::user()->isAdmin()): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-blue-600 font-semibold">
                                Admin
                            </a>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-gray-700 hover:text-red-600">
                                Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-gray-700 hover:text-blue-600">
                            Login
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mx-4 mt-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mx-4 mt-4">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; <?php echo e(date('Y')); ?> Ecommerce Store. All rights reserved.</p>
        </div>
    </footer>
</body>
</html><?php /**PATH C:\Users\admin\Downloads\ecommerce-store (1)\ecommerce-store\resources\views/layouts/app.blade.php ENDPATH**/ ?>
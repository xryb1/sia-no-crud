<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles first (only if they don't exist)
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // Create admin user (only if doesn't exist)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // Create regular user (only if doesn't exist)
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'John Doe',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole('customer');

        // Create sample products
        $this->createSampleProducts();
    }

    private function createSampleProducts()
    {
        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation, 30-hour battery life, and premium sound quality. Perfect for music lovers and professionals.',
                'price' => 149.99,
                'stock' => 25,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Smart Fitness Watch',
                'description' => 'Advanced fitness tracker with heart rate monitoring, GPS, sleep tracking, and smartphone notifications. Water resistant up to 50m.',
                'price' => 299.99,
                'stock' => 15,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Portable Laptop Stand',
                'description' => 'Ergonomic aluminum laptop stand with adjustable height and angle. Improves posture and cooling for better productivity.',
                'price' => 79.99,
                'stock' => 50,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Professional Camera Lens',
                'description' => 'High-performance 50mm f/1.8 lens perfect for portraits and low-light photography. Sharp images with beautiful bokeh.',
                'price' => 399.99,
                'stock' => 8,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Ergonomic Gaming Chair',
                'description' => 'Premium gaming chair with lumbar support, adjustable armrests, and breathable mesh. Designed for long gaming sessions.',
                'price' => 249.99,
                'stock' => 12,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Wireless Mechanical Keyboard',
                'description' => 'Mechanical gaming keyboard with RGB backlighting, wireless connectivity, and Cherry MX switches for optimal performance.',
                'price' => 129.99,
                'stock' => 20,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => '4K External Monitor',
                'description' => '27-inch 4K UHD monitor with IPS panel, USB-C connectivity, and color accuracy perfect for content creators.',
                'price' => 549.99,
                'stock' => 6,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Wireless Charging Pad',
                'description' => 'Fast wireless charging pad compatible with Qi-enabled devices. Sleek design with LED charging indicators.',
                'price' => 39.99,
                'stock' => 100,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Portable SSD Drive',
                'description' => 'High-speed 1TB portable SSD with USB 3.2 interface. Lightning-fast data transfer speeds up to 1050MB/s.',
                'price' => 179.99,
                'stock' => 30,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Smart Home Security Camera',
                'description' => 'Indoor security camera with 1080p resolution, night vision, two-way audio, and cloud storage capabilities.',
                'price' => 89.99,
                'stock' => 40,
                'status' => 'active',
                'image' => null,
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['name' => $productData['name']],
                $productData
            );
        }
    }
}
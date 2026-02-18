<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have some users to assign products to
        if (User::count() < 5) {
            User::factory(10)->create();
        }

        $users = User::all();

        $products = [
            [
                'title' => 'Used HP Pavilion Laptop',
                'description' => 'Core i5, 8GB RAM, 256GB SSD. Battery lasts 4 hours. Good for programming and assignments.',
                'price' => 45000.00,
                'category' => 'Electronics',
                'condition' => 'fairly_used',
                'type' => 'sale',
            ],
            [
                'title' => 'Engineering Mechanics Textbook',
                'description' => 'Statics and Dynamics, 14th Edition by Hibbeler. Barely used, no markings inside.',
                'price' => 2500.00,
                'category' => 'Textbooks',
                'condition' => 'used',
                'type' => 'both',
            ],
            [
                'title' => 'Study Desk and Chair',
                'description' => 'Wooden desk with drawer and ergonomic office chair. Moving out sale.',
                'price' => 12000.00,
                'category' => 'Furniture',
                'condition' => 'fairly_used',
                'type' => 'sale',
            ],
            [
                'title' => 'Scientific Calculator fx-991EX',
                'description' => 'Casio Classwiz fx-991EX. Perfect working condition. Essential for engineering students.',
                'price' => 5000.00,
                'category' => 'Electronics',
                'condition' => 'used',
                'type' => 'both',
            ],
            [
                'title' => 'Portable Power Bank 20000mAh',
                'description' => 'Romoss Sense 6 Plus. Fast charging support. Can charge phone 4-5 times.',
                'price' => 7000.00,
                'category' => 'Electronics',
                'condition' => 'new',
                'type' => 'sale',
            ],
            [
                'title' => 'Standing Fan (Ox 18 inch)',
                'description' => 'Strong breeze, good for hostel rooms. Slightly rusty cage but motor is perfect.',
                'price' => 8500.00,
                'category' => 'Electronics',
                'condition' => 'fairly_used',
                'type' => 'exchange',
            ],
            [
                'title' => 'Nike Air Force 1 Sneakers',
                'description' => 'Size 43. White. Worn a few times but still looks fresh. Original box included.',
                'price' => 15000.00,
                'category' => 'Clothing',
                'condition' => 'fairly_used',
                'type' => 'sale',
            ],
            [
                'title' => 'Small Refrigerator (Table Top)',
                'description' => 'Thermocool table top fridge. Freezes well. Low energy consumption.',
                'price' => 35000.00,
                'category' => 'Electronics',
                'condition' => 'used',
                'type' => 'sale',
            ],
            [
                'title' => 'Gas Cylinder (6kg) + Burner',
                'description' => '6kg cylinder with camp gas burner. Full gas inside.',
                'price' => 9000.00,
                'category' => 'Furniture',
                'condition' => 'used',
                'type' => 'sale',
            ],
            [
                'title' => 'Reading Lamp (Rechargeable)',
                'description' => 'LED touch lamp with flexible neck. battery lasts 6 hours on full charge.',
                'price' => 3000.00,
                'category' => 'Electronics',
                'condition' => 'new',
                'type' => 'both',
            ],
             [
                'title' => 'Introduction to Algorithms Book',
                'description' => 'CLRS 3rd Edition. A bit customized cover with tape but pages are intact.',
                'price' => 4000.00,
                'category' => 'Textbooks',
                'condition' => 'fairly_used',
                'type' => 'exchange',
            ],
             [
                'title' => 'Mattress (6x4.5)',
                'description' => 'Mouka foam student mattress. Clean, no stains. Used for one session only.',
                'price' => 18000.00,
                'category' => 'Furniture',
                'condition' => 'used',
                'type' => 'sale',
            ],
            [
                'title' => 'Extension Box (Surge Protector)',
                'description' => '6 sockets with surge protection. Long cable.',
                'price' => 2500.00,
                'category' => 'Electronics',
                'condition' => 'new',
                'type' => 'sale',
            ],
             [
                'title' => 'Wireless Mouse',
                'description' => 'Logitech silent mouse. USB receiver included. Battery included.',
                'price' => 3500.00,
                'category' => 'Electronics',
                'condition' => 'new',
                'type' => 'both',
            ],
              [
                'title' => 'Smart Watch',
                'description' => 'Generic smart watch, connects to Android/iOS.Step counter, notifications.',
                'price' => 6000.00,
                'category' => 'Electronics',
                'condition' => 'used',
                'type' => 'sale',
            ],
             [
                'title' => 'Backpack (Anti-theft)',
                'description' => 'Grey laptop bag with USB charging port. Water resistant.',
                'price' => 5500.00,
                'category' => 'Clothing',
                'condition' => 'new',
                'type' => 'sale',
            ],
             [
                'title' => 'Electric Kettle',
                'description' => 'Fast boiling kettle. 2.0L capacity. Auto shut-off.',
                'price' => 4500.00,
                'category' => 'Electronics',
                'condition' => 'fairly_used',
                'type' => 'both',
            ],
              [
                'title' => 'Bluetooth Speaker',
                'description' => 'JBL Go 2 copy. Loud bass. Waterproof.',
                'price' => 4000.00,
                'category' => 'Electronics',
                'condition' => 'used',
                'type' => 'sale',
            ],
             [
                'title' => 'Curtains (Set of 2)',
                'description' => 'Blue heavy curtains. Good for blocking light in hostel room.',
                'price' => 3000.00,
                'category' => 'Furniture',
                'condition' => 'fairly_used',
                'type' => 'sale',
            ],
             [
                'title' => 'Chemistry Lab Coat',
                'description' => 'White lab coat size L. Required for CHM101 labs.',
                'price' => 2000.00,
                'category' => 'Clothing',
                'condition' => 'used',
                'type' => 'both',
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create([
                'user_id' => $users->random()->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'price' => $data['price'],
                'category' => $data['category'],
                'type' => $data['type'],
                'condition' => $data['condition'],
                'status' => 'available',
                'campus_location' => 'Main Campus, Hall 2',
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
            
            // Add images via ProductImageSeeder logic here or separate call
             $this->addDummyImages($product);
        }
    }

    private function addDummyImages($product) {
         $images = [
            'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=800&q=80', // Laptop
            'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=80', // Book
            'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=800&q=80', // Sports
            'https://images.unsplash.com/photo-1554629947-334ff61d85dc?auto=format&fit=crop&w=800&q=80', // Desk
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80', // Headphones
        ];

        for($i=0; $i<rand(2,4); $i++) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $images[array_rand($images)], // Using URLs directly for demo. In real app, store local paths.
            ]);
        }
    }
}

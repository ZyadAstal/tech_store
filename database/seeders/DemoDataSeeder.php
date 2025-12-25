<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        $cat1 = Category::create(['name' => 'الجوالات', 'slug' => 'mobiles']);
        $cat2 = Category::create(['name' => 'الأجهزة المنزلية', 'slug' => 'home-devices']);

        Product::create([
            'name' => 'Samsung Galaxy S225 Ultra 256 GB',
            'slug' => 'samsung-s225-ultra',
            'description' => 'هاتف ذكي ممتاز بشاشة عالية الجودة وكاميرا متقدمة.',
            'price' => 1780.00,
            'image' => 'products/phone1.jpeg',
            'category_id' => $cat1->id,
            'is_featured' => true,
        ]);

        Product::create([
            'name' => 'Camon 30 Premier',
            'slug' => 'camon-30-premier',
            'description' => 'هاتف بمواصفات قوية وسعر منافس.',
            'price' => 1500.00,
            'image' => 'products/phone2.webp',
            'category_id' => $cat1->id,
        ]);

        Product::create([
            'name' => 'Eufy Clean L60',
            'slug' => 'eufy-clean-l60',
            'description' => 'مكنسة ذكية لتنظيف فعال.',
            'price' => 1200.00,
            'image' => 'products/robotvac.webp',
            'category_id' => $cat2->id,
            'is_discounted' => true,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategoriler oluştur
        $categories = [
            ['name' => 'Akıllı Telefon', 'slug' => 'akilli-telefon'],
            ['name' => 'Dizüstü Bilgisayar', 'slug' => 'dizustu-bilgisayar'],
            ['name' => 'Tablet', 'slug' => 'tablet'],
            ['name' => 'Oyun Konsolu', 'slug' => 'oyun-konsolu'],
            ['name' => 'Kulaklık', 'slug' => 'kulaklik'],
        ];
    
        foreach ($categories as $cat) {
            \App\Models\Category::create($cat);
        }
    
        // Ürünler oluştur
        $products = [
            ['category_id' => 1, 'name' => 'iPhone 15 Pro', 'slug' => 'iphone-15-pro', 'price' => 45000, 'sku' => 'IP15P001'],
            ['category_id' => 1, 'name' => 'Samsung Galaxy S24', 'slug' => 'samsung-s24', 'price' => 38000, 'sku' => 'SGS24001'],
            ['category_id' => 1, 'name' => 'Google Pixel 8', 'slug' => 'pixel-8', 'price' => 32000, 'sku' => 'GP8001'],
            
            ['category_id' => 2, 'name' => 'MacBook Pro M3', 'slug' => 'macbook-m3', 'price' => 85000, 'sku' => 'MBP001'],
            ['category_id' => 2, 'name' => 'Dell XPS 15', 'slug' => 'dell-xps-15', 'price' => 65000, 'sku' => 'DX15001'],
            ['category_id' => 2, 'name' => 'Asus ROG Strix', 'slug' => 'asus-rog', 'price' => 55000, 'sku' => 'AROG001'],
            
            ['category_id' => 3, 'name' => 'iPad Pro 2024', 'slug' => 'ipad-pro-2024', 'price' => 35000, 'sku' => 'IPP001'],
            ['category_id' => 3, 'name' => 'Samsung Tab S9', 'slug' => 'tab-s9', 'price' => 22000, 'sku' => 'STS9001'],
            
            ['category_id' => 4, 'name' => 'PlayStation 5', 'slug' => 'ps5', 'price' => 25000, 'sku' => 'PS5001'],
            ['category_id' => 4, 'name' => 'Xbox Series X', 'slug' => 'xbox-x', 'price' => 23000, 'sku' => 'XBX001'],
            
            ['category_id' => 5, 'name' => 'Sony WH-1000XM5', 'slug' => 'sony-xm5', 'price' => 8500, 'sku' => 'SXM5001'],
            ['category_id' => 5, 'name' => 'AirPods Pro 2', 'slug' => 'airpods-pro-2', 'price' => 7000, 'sku' => 'APP2001'],
        ];
    
        foreach ($products as $prod) {
            \App\Models\Product::create($prod);
        }
    
        echo "✅ Test verisi oluşturuldu!\n";
    }
}

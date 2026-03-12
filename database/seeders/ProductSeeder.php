<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Điện thoại (category_id: 1)
            ['name' => 'iPhone 15 Pro Max', 'slug' => 'iphone-15-pro-max', 'price' => 34990000, 'description' => 'Điện thoại Apple iPhone 15 Pro Max 256GB, chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch.', 'category_id' => 1, 'stock' => 50, 'view_count' => 1520, 'rating' => 4.8],
            ['name' => 'Samsung Galaxy S24 Ultra', 'slug' => 'samsung-galaxy-s24-ultra', 'price' => 31990000, 'description' => 'Samsung Galaxy S24 Ultra với S Pen tích hợp, camera 200MP, chip Snapdragon 8 Gen 3, Galaxy AI.', 'category_id' => 1, 'stock' => 35, 'view_count' => 1280, 'rating' => 4.7],
            ['name' => 'Xiaomi 14', 'slug' => 'xiaomi-14', 'price' => 12990000, 'description' => 'Xiaomi 14 với camera Leica, chip Snapdragon 8 Gen 3, sạc nhanh 90W.', 'category_id' => 1, 'stock' => 80, 'view_count' => 890, 'rating' => 4.5],
            ['name' => 'OPPO Find X7 Ultra', 'slug' => 'oppo-find-x7-ultra', 'price' => 23990000, 'description' => 'OPPO Find X7 Ultra với hệ thống camera Hasselblad, chip Dimensity 9300.', 'category_id' => 1, 'stock' => 25, 'view_count' => 650, 'rating' => 4.4],

            // Laptop (category_id: 2)
            ['name' => 'MacBook Air M3', 'slug' => 'macbook-air-m3', 'price' => 27990000, 'description' => 'MacBook Air 13 inch chip M3, 8GB RAM, 256GB SSD, pin 18 giờ.', 'category_id' => 2, 'stock' => 20, 'view_count' => 2100, 'rating' => 4.9],
            ['name' => 'Dell XPS 13', 'slug' => 'dell-xps-13', 'price' => 25990000, 'description' => 'Dell XPS 13 Intel Core Ultra 7, 16GB RAM, 512GB SSD, màn hình OLED 13.4 inch.', 'category_id' => 2, 'stock' => 15, 'view_count' => 980, 'rating' => 4.6],
            ['name' => 'ASUS ROG Strix G16', 'slug' => 'asus-rog-strix-g16', 'price' => 35990000, 'description' => 'ASUS ROG Strix G16 gaming laptop, RTX 4060, Intel i7-13650HX, 16GB RAM.', 'category_id' => 2, 'stock' => 10, 'view_count' => 1450, 'rating' => 4.7],
            ['name' => 'Lenovo ThinkPad X1 Carbon', 'slug' => 'lenovo-thinkpad-x1-carbon', 'price' => 32990000, 'description' => 'ThinkPad X1 Carbon Gen 11, Intel i7, 16GB RAM, 512GB SSD, siêu nhẹ 1.12kg.', 'category_id' => 2, 'stock' => 12, 'view_count' => 720, 'rating' => 4.5],

            // Tai nghe (category_id: 3)
            ['name' => 'AirPods Pro 2', 'slug' => 'airpods-pro-2', 'price' => 5990000, 'description' => 'Apple AirPods Pro 2 với chip H2, chống ồn chủ động, âm thanh không gian.', 'category_id' => 3, 'stock' => 100, 'view_count' => 3200, 'rating' => 4.8],
            ['name' => 'Sony WH-1000XM5', 'slug' => 'sony-wh-1000xm5', 'price' => 7490000, 'description' => 'Tai nghe chụp tai Sony WH-1000XM5, chống ồn tốt nhất, pin 30 giờ.', 'category_id' => 3, 'stock' => 40, 'view_count' => 1800, 'rating' => 4.9],
            ['name' => 'Samsung Galaxy Buds3 Pro', 'slug' => 'samsung-galaxy-buds3-pro', 'price' => 4990000, 'description' => 'Galaxy Buds3 Pro với ANC thông minh, âm thanh 360 Audio, chống nước IPX7.', 'category_id' => 3, 'stock' => 60, 'view_count' => 950, 'rating' => 4.5],

            // Đồng hồ thông minh (category_id: 4)
            ['name' => 'Apple Watch Series 9', 'slug' => 'apple-watch-series-9', 'price' => 10990000, 'description' => 'Apple Watch Series 9 GPS, chip S9, Double Tap, màn hình always-on.', 'category_id' => 4, 'stock' => 30, 'view_count' => 1650, 'rating' => 4.7],
            ['name' => 'Samsung Galaxy Watch 6', 'slug' => 'samsung-galaxy-watch-6', 'price' => 6990000, 'description' => 'Galaxy Watch 6 Classic với vòng bezel xoay, đo huyết áp, ECG.', 'category_id' => 4, 'stock' => 25, 'view_count' => 820, 'rating' => 4.4],
            ['name' => 'Garmin Venu 3', 'slug' => 'garmin-venu-3', 'price' => 11990000, 'description' => 'Garmin Venu 3 GPS multisport smartwatch, AMOLED, pin 14 ngày.', 'category_id' => 4, 'stock' => 15, 'view_count' => 580, 'rating' => 4.6],

            // Phụ kiện (category_id: 5)
            ['name' => 'Sạc nhanh Anker 65W', 'slug' => 'sac-nhanh-anker-65w', 'price' => 890000, 'description' => 'Anker 65W GaN charger, 3 cổng USB-C/USB-A, sạc nhanh cho laptop và điện thoại.', 'category_id' => 5, 'stock' => 200, 'view_count' => 4500, 'rating' => 4.6],
            ['name' => 'Chuột Logitech MX Master 3S', 'slug' => 'chuot-logitech-mx-master-3s', 'price' => 2490000, 'description' => 'Chuột không dây Logitech MX Master 3S, cảm biến 8000 DPI, kết nối 3 thiết bị.', 'category_id' => 5, 'stock' => 45, 'view_count' => 2100, 'rating' => 4.8],
            ['name' => 'Bàn phím cơ Keychron K2', 'slug' => 'ban-phim-co-keychron-k2', 'price' => 1890000, 'description' => 'Keychron K2 75% wireless mechanical keyboard, switch Gateron Brown, RGB.', 'category_id' => 5, 'stock' => 30, 'view_count' => 1350, 'rating' => 4.5],

            // Máy tính bảng (category_id: 6)
            ['name' => 'iPad Air M2', 'slug' => 'ipad-air-m2', 'price' => 16990000, 'description' => 'iPad Air M2 11 inch, chip M2, hỗ trợ Apple Pencil Pro, Magic Keyboard.', 'category_id' => 6, 'stock' => 20, 'view_count' => 1100, 'rating' => 4.7],
            ['name' => 'Samsung Galaxy Tab S9', 'slug' => 'samsung-galaxy-tab-s9', 'price' => 18990000, 'description' => 'Samsung Galaxy Tab S9 Ultra 14.6 inch, S Pen đi kèm, chip Snapdragon 8 Gen 2.', 'category_id' => 6, 'stock' => 18, 'view_count' => 780, 'rating' => 4.5],
            ['name' => 'Xiaomi Pad 6', 'slug' => 'xiaomi-pad-6', 'price' => 6990000, 'description' => 'Xiaomi Pad 6 11 inch, Snapdragon 870, màn hình 144Hz, pin 8840mAh.', 'category_id' => 6, 'stock' => 55, 'view_count' => 920, 'rating' => 4.3],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Điện thoại',
                'slug' => 'dien-thoai',
                'description' => 'Điện thoại thông minh các loại',
                'status' => 'active',
            ],
            [
                'name' => 'Laptop',
                'slug' => 'laptop',
                'description' => 'Máy tính xách tay cho công việc và giải trí',
                'status' => 'active',
            ],
            [
                'name' => 'Tai nghe',
                'slug' => 'tai-nghe',
                'description' => 'Tai nghe bluetooth và có dây',
                'status' => 'active',
            ],
            [
                'name' => 'Đồng hồ thông minh',
                'slug' => 'dong-ho-thong-minh',
                'description' => 'Smartwatch và fitness tracker',
                'status' => 'active',
            ],
            [
                'name' => 'Phụ kiện',
                'slug' => 'phu-kien',
                'description' => 'Phụ kiện công nghệ các loại',
                'status' => 'active',
            ],
            [
                'name' => 'Máy tính bảng',
                'slug' => 'may-tinh-bang',
                'description' => 'Tablet cho học tập và làm việc',
                'status' => 'active',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

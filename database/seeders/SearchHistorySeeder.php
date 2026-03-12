<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SearchHistory;

class SearchHistorySeeder extends Seeder
{
    public function run(): void
    {
        $keywords = [
            'iPhone', 'Samsung', 'laptop gaming', 'tai nghe bluetooth',
            'sạc nhanh', 'MacBook', 'iPad', 'AirPods',
            'điện thoại giá rẻ', 'laptop văn phòng',
            'smartwatch', 'chuột không dây', 'bàn phím cơ',
            'iPhone 15', 'Galaxy S24',
        ];

        $ips = ['192.168.1.1', '192.168.1.2', '10.0.0.1', '172.16.0.1', '192.168.0.100'];

        foreach ($keywords as $keyword) {
            $count = rand(1, 5);
            for ($i = 0; $i < $count; $i++) {
                SearchHistory::create([
                    'keyword' => $keyword,
                    'user_ip' => $ips[array_rand($ips)],
                ]);
            }
        }
    }
}

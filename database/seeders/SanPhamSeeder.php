<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SanPhamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('san_pham')->insert([
            [
                'ten_san_pham' => 'iPhone 14',
                'gia' => 25000000,
                'so_luong' => 10,
                'mo_ta' => 'Điện thoại Apple mới nhất',
                'danh_muc_id' => 1,
            ],
            [
                'ten_san_pham' => 'MacBook Pro 16"',
                'gia' => 55000000,
                'so_luong' => 5,
                'mo_ta' => 'Laptop mạnh mẽ',
                'danh_muc_id' => 2,
            ],
            [
                'ten_san_pham' => 'Tai nghe Bluetooth',
                'gia' => 1200000,
                'so_luong' => 20,
                'mo_ta' => 'Tai nghe không dây',
                'danh_muc_id' => 3,
            ],
        ]);
    }
}

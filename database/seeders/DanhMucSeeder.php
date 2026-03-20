<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('danh_muc')->insert([
            ['ten_danh_muc' => 'Điện thoại', 'mo_ta' => 'Điện thoại thông minh'],
            ['ten_danh_muc' => 'Laptop', 'mo_ta' => 'Laptop từ các hãng nổi tiếng'],
            ['ten_danh_muc' => 'Phụ kiện', 'mo_ta' => 'Phụ kiện điện tử'],
        ]);
    }
}

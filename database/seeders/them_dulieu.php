<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class them_dulieu extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $monhoc =[
            ['tenmh'=>"Trí tuệ nhân tạo", 'sotinchi'=> 4],
            ['tenmh'=>"Truyền tin", 'sotinchi'=> 4],
            ['tenmh'=>"Đồ Họa", 'sotinchi'=> 8],
            ['tenmh'=>"Văn Phạm", 'sotinchi'=> 7],
            ['tenmh'=>"Đàm Thoại", 'sotinchi'=> 5],
            ['tenmh'=>"Vật Lý nguyên tử", 'sotinchi'=> 4],
            ['tenmh'=>"Vật lý đại cương", 'sotinchi'=> 4],
            ['tenmh'=>"Triết học", 'sotinchi'=> 6],
            ['tenmh'=>"Toán đại cương", 'sotinchi'=> 4]
        ];
        try{
            foreach($monhoc as $mh)
            {
                DB::table("monhoc")->insert($mh);
            }
        }
        catch(\Throwable $th)
        { }
    }
}

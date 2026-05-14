<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class them_dulieu_khoa extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $khoa =[
            ['Tenkhoa'=>"Công nghệ thông tin"],
            ['Tenkhoa'=>"Đại cương"],
            ['Tenkhoa'=>"Quan hệ hợp tác quốc tế"],
            ['Tenkhoa'=>"Cơ khí"]

        ];
        try{
            foreach($khoa as $kh)
            {
                DB::table("khoa")->insert($kh);
            }
        }
        catch(\Throwable $th)
        { }
    }
}

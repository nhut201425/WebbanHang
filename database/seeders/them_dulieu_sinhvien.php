<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class them_dulieu_sinhvien extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sinhvien =[
            ['Hosv'=>"Nguyễn thị", 'Tensv'=> "Hải", 'Phai'=>"Nữ", 'Ngaysinh'=>"79/03/23", 'Noisinh'=>"Sài Gòn", 'Diachi'=>"12 Võ Văn Tần Q3", 'Malop'=> 1 , 'Hocbong'=> 10000000000, 'Hinh'=>""],
            ['Hosv'=>"Trần văn", 'Tensv'=> "Chính", 'Phai'=>"Nam", 'Ngaysinh'=>"80/12/24", 'Noisinh'=>"Sài Gòn", 'Diachi'=>"3 Nguyễn Bỉnh Khiêm", 'Malop'=> 2 , 'Hocbong'=> 120000, 'Hinh'=>""],
            ['Hosv'=>"Lê thị Bạch", 'Tensv'=> "Yến", 'Phai'=>"Nữ", 'Ngaysinh'=>"77/02/21", 'Noisinh'=>"Hà Nội", 'Diachi'=>"75 Pastuer Q3Q3", 'Malop'=> 1 , 'Hocbong'=> 140000, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""],
            ['Hosv'=>"", 'Tensv'=> "", 'Phai'=>"", 'Ngaysinh'=>"", 'Noisinh'=>"", 'Diachi'=>"", 'Malop'=> 1 , 'Hocbong'=> 1, 'Hinh'=>""]
        ];
        try{
            foreach($sinhvien as $sv)
            {
                DB::table("sinhvien")->insert($sv);
            }
        }
        catch(\Throwable $th)
        { }
    }
}

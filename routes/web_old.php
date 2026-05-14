<?php
use App\Http\Controllers\Buoi06Controller;
use App\Http\Controllers\QLSVController;
use App\Http\Controllers\Buoi08Controller;
use Illuminate\Support\Facades\Route;
Route::get('/testalert', function(){
    return view("testalert");
    });

Route::get('/chao', function () {
    return 'Laravel Kính chào các bạn';
});

Route::group(["prefix" => "Buoi06"], function(){
    Route::get("/timketqua/{id}",[Buoi06Controller::class, "tim_ketqua"]);
    Route::get("/timmonhoc/{id}", [Buoi06Controller::class, "tim_monhoc"]);
    Route::get("/dsmonhoc", [Buoi06Controller::class, "getBang_MonHoc"])->name("dsmonhoc");
    Route::get("/themmonhoc", [Buoi06Controller::class, "getthem_MonHoc"])->name("themmonhoc");
    Route::post("/themmonhoc", [Buoi06Controller::class, "postluu_MonHoc"])->name("luumonhoc");
    Route::get("/suamonhoc/{mamh}", [Buoi06Controller::class, "getSua_MonHoc"])->name("suamonhoc");
    Route::post("/suamonhoc/{mamh}", [Buoi06Controller::class, "postSua_MonHoc"])->name("cnmonhoc");
    Route::get("/xoamonhoc/{mamh}", [Buoi06Controller::class, "getxoa_MonHoc"])->name("xoamonhoc");
    Route::get("/dssinhvien", [Buoi06Controller::class, "getBang_SinhVien"]);
    });

Route::group(["prefix" => "QLSV"], function(){
        Route::get("/dsmonhoc", [QLSVController::class, "getDSMonHoc"])->name("dsmonhoc");
        Route::get("/themmonhoc", [QLSVController::class,"getThemMonHoc"])->name("themmonhoc");
        Route::post("/themmonhoc", [QLSVController::class,"postThemMonHoc"])->name("themmonhoc");
        Route::get("/suamonhoc/{mamh}", [QLSVController::class, "getSuaMonHoc"])->name("suamonhoc");
        Route::post("/suamonhoc/{mamh}",[QLSVController::class, "postSuaMonHoc"])->name("suamonhoc");
        Route::get("/xoamonhoc/{mamh}", [QLSVController::class, "getXoaMonHoc"])->name("xoamonhoc");
        Route::get("/dslophoc", [QLSVController::class, "getDSLopHoc"])->name("dslophoc");
        Route::get("/themlophoc", [QLSVController::class,"getThemLopHoc"])->name("themlophoc");
        Route::post("/themlophoc", [QLSVController::class,"postThemLopHoc"])->name("themlophoc");
        Route::get("/sualophoc/{malop}", [QLSVController::class, "getSuaLopHoc"])->name("sualophoc");
        Route::post("/sualophoc/{malop}",[QLSVController::class, "postSuaLopHoc"])->name("sualophoc");
        Route::get("/xoalophoc/{malop}", [QLSVController::class, "getXoaLopHoc"])->name("xoalophoc");
        });

Route::group(["prefix" => "Buoi08"], function(){
            Route::get("/", [Buoi08Controller::class, "trangchu"])->name("trangchu");
            Route::get('/themsinhvien', [Buoi08Controller::class, 'getThemSV'])->name('getthemsv');
            Route::post('/themsinhvien', [Buoi08Controller::class, 'postThemSV'])->name('postthemsv');
            Route::get('/suasinhvien/{masv}', [Buoi08Controller::class, 'getSuaSV'])->name('getsuasv');
            Route::post('/suasinhvien/{masv}', [Buoi08Controller::class, 'postSuaSV'])->name('postsuasv');
            Route::delete('/xoasinhvien/{masv}', [Buoi08Controller::class, 'xoaSV'])->name('xoasv');
            });


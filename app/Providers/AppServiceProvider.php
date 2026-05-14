<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\ProductType;
use Illuminate\Support\Facades\View;
use App\Models\Slide;
use App\Models\Products;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function boot()
    {
        $loai_sanpham = ProductType::all();
        View::share('loai_sanpham', $loai_sanpham);
        paginator::useBootstrap();
        view()->composer("layouts/header", function($view){
        $loai_sanpham = Products::all();
        $view->with("loai_sanpham", $loai_sanpham);
        });
        view()->composer(["layouts/header","page/dathang"], function($view){
        if (Session('cart'))
        {
        $oldcart = Session::get('cart');
        $cart = new Cart($oldcart);
        $view->with(['cart' => Session::get('cart'), 'product_cart' => $cart->items, 'totalprice' => $cart->totalPrice, 'totalqty' => $cart->totalQty]);
        
        }
        });
        View::composer('*', function ($view) {
            if (Session()->has('cart')) {
                $oldCart = Session()->get('cart');
                $cart = new Cart($oldCart);
                $view->with('product_cart', $cart->items)->with('totalQty', $cart->totalQty);
            } else {
                $view->with('product_cart', null)->with('totalQty', 0);
            }
        });
    }

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(): void
    // {
    //     Paginator::useBootstrap();
    //     $theloai = Theloai::all();
    //     $slide = Slide::all();
    //     View::share(["theloai" => $theloai, "slide" => $slide]);
    // }
}

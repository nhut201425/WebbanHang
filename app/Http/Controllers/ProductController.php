<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductType; // Để lấy danh sách loại sản phẩm
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // Danh sách sản phẩm
    public function get_index() {
        $dssp = Products::with('loaiSanPham')->paginate(10); // dùng with() để eager load
        return view('admin.sanpham.danhsach', compact('dssp'));
    }

    // Hiển thị form thêm mới
    public function get_AddProduct() {
        $dsloai = ProductType::all(); // Lấy loại sản phẩm để hiển thị trong <select>
        return view("admin.sanpham.themmoi", compact("dsloai"));
    }

    // Xử lý thêm mới
    public function post_AddProduct(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit_price' => 'required|numeric',
            'id_type' => 'required|exists:type_products,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);
    
        $fileName = null;
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image/product'), $fileName);
        }
    
        $product = new Products();
        $product->name = $request->name;
        $product->unit_price = $request->unit_price;
        $product->id_type = $request->id_type;
        $product->image = $fileName;
        $product->description = $request->description;
        $product->save();
    
        return redirect()->back()->with('success', 'Thêm sản phẩm thành công');
    }

    // Hiển thị form cập nhật
    public function get_EditProduct($id) {
        $product = Products::findOrFail($id);
        $dsloai = ProductType::all();
        return view("admin.sanpham.sua", compact("product", "dsloai"));
    }

    // Xử lý cập nhật
    public function post_EditProduct(Request $request, $id) {
        $val = $request->all();

        $request->validate([
            "name" => "required",
            "description" => "required",
            "unit_price" => "required|numeric",
            // "promotion_price" => "nullable|numeric",
            "id_type" => "required|exists:types,id"
        ]);

        $product = Products::findOrFail($id);
        $product->name = $val["name"];
        $product->description = $val["description"];
        $product->unit_price = $val["unit_price"];
        // $product->promotion_price = $val["promotion_price"];
        $product->id_type = $val["id_type"];

        // Nếu có hình mới thì thay thế
        if($request->hasFile("image")) {
            $file = $request->file("image");
            $filename = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path("/image/product"), $filename);
            $product->image = $filename;
        }
        $product->save();

        return redirect()->route("productindex")->with("success", "Cập nhật sản phẩm thành công!");
    }

    // Xoá sản phẩm
    public function get_DeleteProduct($id) {
        $product = Products::findOrFail($id);
        $product->delete();
        return redirect()->route("productindex")->with("success", "Đã xoá sản phẩm.");
    }
}

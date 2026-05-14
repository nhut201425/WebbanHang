<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $table = "products";
    protected $primaryKey = "id";
    public $timestamps = false;

    public function bill_detail()
    {
    return $this->hasMany(Bill_Detail::class, "id_product", "id");
    }
    public function type_products()
    {
    return $this->belongsTo(ProductType::class, "id_type", "id");
    }
    public function loaiSanPham()
    {
    return $this->belongsTo(ProductType::class, 'id_type', 'id');
    }

    
}

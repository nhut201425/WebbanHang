<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Loaitin extends Model
{
use HasFactory;
protected $table = 'loaitin';
protected $primaryKey = 'id';
public $incrementing = true;
public $timestamps = false;
protected $fillable = ['idTheLoai','Ten', 'TenKhongDau'];
public function theloai()
{
return $this->belongsTo(Theloai::class, "idTheLoai", "id");
}
public function tintucs()
{
return $this->hasMany(Tintuc::class, "idLoaiTin", "id");
}
}
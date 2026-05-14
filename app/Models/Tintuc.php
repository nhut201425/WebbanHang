<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Tintuc extends Model
{
use HasFactory;
protected $table = 'tintuc';
protected $primaryKey = 'id';
public $incrementing = true;
public $timestamps = false;
protected $fillable =['TieuDe','TieuDeKhongDau','TomTat','NoiDung','Hinh','NoiBat','SoLuotXem','idLoaiTin'];
public function loaitin()
{
return $this->belongsTo(Loaitin::class, "idLoaiTin", "id");
}
public function comments()
{
return $this->hasMany(Comment::class, "idTinTuc", "id");
}
}
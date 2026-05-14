<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Theloai extends Model
{
    use HasFactory;
    protected $table = 'theloai';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = ['Ten', 'TenKhongDau'];
    public function loaitins()
    {
    return $this->hasMany(Loaitin::class, "idTheLoai", "id");
    }

    public function tintucs()
    {
    return $this->hasManyThrough(Tintuc::class, Loaitin::class, "idTheLoai", "idLoaiTin", "id");
    }
}
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Comment extends Model
{
use HasFactory;
protected $table = 'comment';
protected $primaryKey = 'id';
public $incrementing = true;
public $timestamps = false;
protected $fillable = ['NoiDung','idUser', 'idTinTuc'];
public function tintuc()
{
return $this->belongsTo(Tintuc::class, "idTinTuc", "id");
}
public function user()
{
return $this->belongsTo(User::class, "idUser", "id");
}
}
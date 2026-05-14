<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $table = "customer";
    protected $primaryKey = "id";
    protected $timestamp = "false";
    public function bills()
    {
    return $this->hasMany(Bills::class, "id_customer", "id");
    }
}

<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanhMuc extends Model
{
    //
    use HasFactory;
    protected $fillable = ['ten_danh_muc'];
    protected $table = 'danh_muc';

    public function sanpham() {
        return $this->hasMany(SanPham::class);
    }
}


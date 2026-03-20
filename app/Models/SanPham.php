<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class SanPham extends Model
{
    //
    use HasFactory;
    protected $table = 'san_pham';
    protected $fillable = [
        'ten_san_pham',
        'gia',
        'so_luong',
        'mo_ta',
        'danh_muc_id'
    ];

    public function danhmuc() {
        return $this->belongsTo(DanhMuc::class, 'danh_muc_id');
    }
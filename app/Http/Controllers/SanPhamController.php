<?php
namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\DanhMuc;
use Illuminate\Http\Request;

class SanPhamController extends Controller
{
    public function index() {
        $sanpham = SanPham::with('danhmuc')->paginate(10);
        return view('index', compact('sanpham'));
    }

    public function create() {
        $danhmuc = DanhMuc::all();
        return view('create', compact('danhmuc'));
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'ten_san_pham' => 'required',
        'gia' => 'required|numeric',
        'danh_muc_id' => 'required',
        'so_luong' => 'required|integer',
        'mo_ta' => 'nullable'
    ]);

    \App\Models\SanPham::create($data);

    return redirect()->back()->with('success', 'Thêm thành công!');
}

    public function edit($id) {
        $sanpham = SanPham::findOrFail($id);
        $danhmuc = DanhMuc::all();
        return view('edit', compact('sanpham', 'danhmuc'));
    }

    public function update(Request $request, $id) {
        $sanpham = SanPham::findOrFail($id);
        $request->validate([
            'ten_san_pham' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required|exists:danh_muc,id',
        ]);
        $sanpham->update($request->only('ten_san_pham', 'gia', 'danh_muc_id', 'so_luong', 'mo_ta'));
        return redirect('/sanpham');
    }

    public function destroy($id) {
        $sanpham = SanPham::findOrFail($id);
        $sanpham->delete();
        return redirect('/sanpham');
    }
}

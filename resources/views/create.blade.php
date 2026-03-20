<h2>Thêm sản phẩm</h2>

<!-- ✅ Nút quay lại -->
<a href="{{ route('sanpham.index') }}" style="display:inline-block; margin-bottom:10px;">
    ← Quay lại
</a>

<!-- ✅ Hiển thị lỗi -->
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sanpham.store') }}" method="POST">
    @csrf

    <div>
        <input type="text" name="ten_san_pham" placeholder="Tên">
    </div>

    <div>
        <input type="number" name="gia" placeholder="Giá">
    </div>

    <div>
        <select name="danh_muc_id">
            <option value="">-- Chọn danh mục --</option>
            <option value="1">Điện thoại</option>
        </select>
    </div>

    <div>
        <input type="number" name="so_luong" placeholder="Số lượng">
    </div>

    <div>
        <textarea name="mo_ta" placeholder="Mô tả"></textarea>
    </div>

    <button type="submit">Lưu</button>
</form>
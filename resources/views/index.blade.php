<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #1e3a8a, #2563eb);
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: #cbd5f5;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        /* Header */
        .header {
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        /* Card */
        .card {
            border-radius: 12px;
            border: none;
        }

        /* Table */
        .table thead {
            background: #2563eb;
            color: white;
        }

        .table tbody tr:hover {
            background: #f1f5ff;
        }

        /* Giá */
        .price {
            color: #16a34a;
            font-weight: bold;
        }

        /* Nút thêm */
        .btn-primary {
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background: #1e40af;
        }

        /* ===== NÚT SỬA & XÓA MỚI ===== */

        /* Sửa - xanh ngọc */
        .btn-edit {
            background: #0ea5e9;
            color: white;
            border: none;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background: #0284c7;
            transform: translateY(-1px);
        }

        /* Xóa - đỏ hồng */
        .btn-delete {
            background: #f43f5e;
            color: white;
            border: none;
            transition: 0.2s;
        }

        .btn-delete:hover {
            background: #be123c;
            transform: translateY(-1px);
        }

        .btn-action {
            display: flex;
            gap: 5px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4 class="mb-4">ADMIN</h4>
            <a href="#">👤 ToanNguyen</a>
            <a href="#">📦 Sản phẩm</a>
            <a href="#">📦 Danh mục</a>

        </div>

        <!-- Main -->
        <div class="col-md-10 p-0">

            <!-- Header -->
            <div class="header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Danh sách sản phẩm</h4>
                <a href="{{ route('sanpham.create') }}" class="btn btn-primary">
                    + Thêm sản phẩm
                </a>
            </div>

            <!-- Content -->
            <div class="p-4">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Giá</th>
                                    <th width="150">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sanpham as $sp)
                                <tr>
                                    <td>{{ $sp->id }}</td>
                                    <td>{{ $sp->ten_san_pham }}</td>
                                    <td class="price">
                                        {{ number_format($sp->gia) }} đ
                                    </td>
                                    <td>
                                        <div class="btn-action">
                                            <a href="{{ route('sanpham.edit', $sp->id) }}"
                                               class="btn btn-sm btn-edit">
                                                Sửa
                                            </a>

                                            <form action="{{ route('sanpham.destroy', $sp->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-delete"
                                                        onclick="return confirm('Xóa sản phẩm này?')">
                                                    Xóa
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $sanpham->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
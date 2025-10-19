<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
require_once "config.php";

$message = "";
$alert_type = "danger";

// Xử lý thêm mới Đơn mua (bảng DONMUA)
if (isset($_POST['add'])) {
    $soDonMua = $_POST['SoDonMua'];
    $ngayMua = $_POST['NgayMua'];
    $maNCC = $_POST['MaNCC'];

    try {
        $sql = "INSERT INTO DONMUA (SoDonMua, NgayMua, MaNCC) VALUES (?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("sss", $soDonMua, $ngayMua, $maNCC);
        $stmt->execute();
        $stmt->close();
        $message = "✅ Thêm đơn mua thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $message = "❌ Số Đơn mua đã tồn tại, vui lòng nhập số khác!";
        } else {
            $message = "❌ Lỗi: " . $e->getMessage();
        }
    }
}

// Xử lý sửa Đơn mua
if (isset($_POST['edit'])) {
    $soDonMua = $_POST['SoDonMua'];
    $ngayMua = $_POST['NgayMua'];
    $maNCC = $_POST['MaNCC'];

    $sql = "UPDATE DONMUA SET NgayMua=?, MaNCC=? WHERE SoDonMua=?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("sss", $ngayMua, $maNCC, $soDonMua);
    $stmt->execute();
    $stmt->close();
    $message = "✅ Cập nhật đơn mua thành công!";
    $alert_type = "success";
}

// Xử lý xóa Đơn mua
if (isset($_POST['delete_id'])) {
    $soDonMua = $_POST['delete_id'];
    try {
        // Xóa dòng mua trước
        $sql = "DELETE FROM DONGMUA WHERE SoDonMua=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $soDonMua);
        $stmt->execute();
        $stmt->close();
        
        // Xóa đơn mua
        $sql = "DELETE FROM DONMUA WHERE SoDonMua=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $soDonMua);
        $stmt->execute();
        $stmt->close();
        
        $message = "🗑️ Đã xóa đơn mua thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        $message = "❌ Không thể xóa đơn mua: " . $e->getMessage();
    }
}

// Tìm kiếm
$search = $_GET['search'] ?? "";

// Số bản ghi mỗi trang
$limit = $_GET['limit'] ?? 10;
$limit = in_array($limit, [10, 20, 50]) ? $limit : 10;

$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

$where = "";
if ($search != "") {
    $where = "WHERE dm.SoDonMua LIKE '%$search%' OR ncc.TenNCC LIKE '%$search%'";
}

// Đếm tổng số đơn mua
$total = $link->query("SELECT COUNT(DISTINCT dm.SoDonMua) as total FROM DONMUA dm 
    LEFT JOIN NHACUNGCAP ncc ON dm.MaNCC = ncc.MaNCC 
    $where")->fetch_assoc()['total'];
$pages = ceil($total / $limit);

// Lấy danh sách đơn mua với chi tiết hàng hóa
$result = $link->query("SELECT dm.SoDonMua, dm.NgayMua, dm.MaNCC, ncc.TenNCC,
    GROUP_CONCAT(h.TenH SEPARATOR ', ') as DanhSachHang,
    GROUP_CONCAT(CONCAT(dmua.SLMua, ' ', h.DVT) SEPARATOR ', ') as SoLuongMua,
    SUM(dmua.SLMua) as TongSoLuong
    FROM DONMUA dm 
    LEFT JOIN NHACUNGCAP ncc ON dm.MaNCC = ncc.MaNCC 
    LEFT JOIN DONGMUA dmua ON dm.SoDonMua = dmua.SoDonMua
    LEFT JOIN HANG h ON dmua.MaHang = h.MaHang
    $where 
    GROUP BY dm.SoDonMua, dm.NgayMua, dm.MaNCC, ncc.TenNCC
    ORDER BY dm.NgayMua DESC 
    LIMIT $limit OFFSET $offset");

// Lấy danh sách NCC cho dropdown
$nccList = $link->query("SELECT MaNCC, TenNCC FROM NHACUNGCAP ORDER BY TenNCC");
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đơn Mua - Quản Lý Kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 30px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-sm {
            padding: 4px 10px;
        }

        .navbar {
            background: linear-gradient(135deg, #4a69bd, #6a11cb, #2575fc);
        }

        .navbar-brand,
        .nav-link,
        .dropdown-toggle {
            color: #fff !important;
            font-weight: 500;
        }

        .nav-link:hover,
        .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
        }

        .table td {
            vertical-align: middle;
        }

        .badge-success {
            background-color: #28a745;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
                📦 <span class="ms-2">Hệ Thống Quản Lý Kho</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- Quản lý -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Quản lý
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="nhacungcap.php">🏭 Nhà cung cấp</a></li>
                            <li><a class="dropdown-item" href="khachhang.php">👥 Khách hàng</a></li>
                            <li><a class="dropdown-item" href="hang.php">📦 Hàng hóa</a></li>
                            <li><a class="dropdown-item" href="kho.php">🏢 Kho</a></li>
                        </ul>
                    </li>

                    <!-- Nghiệp vụ -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= basename($_SERVER['PHP_SELF'])=='donmua.php'?'active':'' ?>"
                            href="#" role="button" data-bs-toggle="dropdown">
                            Nghiệp vụ
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item <?= basename($_SERVER['PHP_SELF'])=='donmua.php'?'active':'' ?>"
                                    href="donmua.php">🛒 Đơn mua</a></li>
                            <li><a class="dropdown-item" href="dondat.php">📑 Đơn đặt</a></li>
                            <li><a class="dropdown-item" href="phieunhap.php">📥 Phiếu nhập</a></li>
                            <li><a class="dropdown-item" href="phieugiao.php">📤 Phiếu giao</a></li>
                        </ul>
                    </li>

                    <!-- Tài chính -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Tài chính
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="thongketonkho.php">📝 Thống kê tồn kho</a></li>
                            <li><a class="dropdown-item" href="thongkethuchi.php">🏦 Thống kê thu chi</a></li>
                        </ul>
                    </li>
                </ul>

                <!-- User info -->
                <span class="navbar-text me-3 text-light">
                    👤 Xin chào, <b><?php echo $_SESSION["username"]; ?></b>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>🛒 Quản lý Đơn Mua</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Thêm mới</button>
        </div>

        <!-- Tìm kiếm -->
        <form class="row g-3 mb-3" method="get">
            <div class="col-md-4">
                <input class="form-control" type="search" name="search" placeholder="🔍 Tìm kiếm..."
                    value="<?= $search ?>">
            </div>
            <div class="col-md-2">
                <select name="limit" class="form-select" onchange="this.form.submit()">
                    <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                    <option value="20" <?= $limit == 20 ? 'selected' : '' ?>>20</option>
                    <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary" type="submit">Tìm</button>
            </div>
        </form>

        <!-- Thông báo -->
        <?php if ($message): ?>
            <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Bảng danh sách -->
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Số Đơn Mua</th>
                            <th>Ngày Mua</th>
                            <th>Nhà Cung Cấp</th>
                            <th>Danh Sách Hàng</th>
                            <th>Số Lượng</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($row['SoDonMua']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['NgayMua'])) ?></td>
                                    <td><?= htmlspecialchars($row['TenNCC']) ?></td>
                                    <td><?= htmlspecialchars($row['DanhSachHang'] ?? 'Chưa có hàng') ?></td>
                                    <td><span class="badge badge-success"><?= htmlspecialchars($row['SoLuongMua'] ?? '0') ?></span></td>
                                    <td>
                                        <a href="dongmua_detail.php?id=<?= urlencode($row['SoDonMua']) ?>" 
                                           class="btn btn-info btn-sm">
                                            👁️ Chi tiết
                                        </a>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal" 
                                            data-so="<?= htmlspecialchars($row['SoDonMua']) ?>"
                                            data-ngay="<?= htmlspecialchars($row['NgayMua']) ?>"
                                            data-ncc="<?= htmlspecialchars($row['MaNCC']) ?>">
                                            ✏️ Sửa
                                        </button>

                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="<?= htmlspecialchars($row['SoDonMua']) ?>">
                                            🗑️ Xóa
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Không có dữ liệu</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <?php if ($pages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link"
                                    href="?page=<?= $page - 1 ?>&limit=<?= $limit ?>&search=<?= $search ?>">«</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link"
                                    href="?page=<?= $i ?>&limit=<?= $limit ?>&search=<?= $search ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $pages): ?>
                            <li class="page-item">
                                <a class="page-link"
                                    href="?page=<?= $page + 1 ?>&limit=<?= $limit ?>&search=<?= $search ?>">»</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal thêm -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">➕ Thêm Đơn Mua Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Số Đơn Mua <span class="text-danger">*</span></label>
                        <input type="text" name="SoDonMua" class="form-control" required placeholder="Ví dụ: DM001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Mua <span class="text-danger">*</span></label>
                        <input type="date" name="NgayMua" class="form-control" required
                            value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nhà Cung Cấp <span class="text-danger">*</span></label>
                        <select name="MaNCC" class="form-select" required>
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php 
                            $nccList->data_seek(0);
                            while ($ncc = $nccList->fetch_assoc()): ?>
                                <option value="<?= $ncc['MaNCC'] ?>"><?= htmlspecialchars($ncc['TenNCC']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <small>💡 Sau khi thêm đơn mua, bạn có thể thêm chi tiết hàng hóa tại trang Chi tiết đơn mua</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add" class="btn btn-success">💾 Lưu</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal sửa -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">✏️ Sửa Thông Tin Đơn Mua</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="SoDonMua" id="editSo">
                    <div class="mb-3">
                        <label class="form-label">Số Đơn Mua</label>
                        <input type="text" class="form-control" id="editSoDisplay" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Mua <span class="text-danger">*</span></label>
                        <input type="date" name="NgayMua" id="editNgay" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nhà Cung Cấp <span class="text-danger">*</span></label>
                        <select name="MaNCC" id="editNCC" class="form-select" required>
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php 
                            $nccList->data_seek(0);
                            while ($ncc = $nccList->fetch_assoc()): ?>
                                <option value="<?= $ncc['MaNCC'] ?>"><?= htmlspecialchars($ncc['TenNCC']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-success">💾 Lưu thay đổi</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal xóa -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">⚠️ Xác nhận xóa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="delete_id" id="deleteId">
                    <p class="mb-0">Bạn có chắc chắn muốn xóa <b>Đơn mua</b> này không?</p>
                    <p class="text-danger mb-0"><small>⚠️ Hành động này sẽ xóa cả chi tiết hàng hóa trong đơn!</small></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">🗑️ Xóa</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Truyền dữ liệu vào modal sửa
        var editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var so = button.getAttribute('data-so');
            document.getElementById('editSo').value = so;
            document.getElementById('editSoDisplay').value = so;
            document.getElementById('editNgay').value = button.getAttribute('data-ngay');
            document.getElementById('editNCC').value = button.getAttribute('data-ncc');
        });

        // Truyền dữ liệu vào modal xóa
        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('deleteId').value = button.getAttribute('data-id');
        });

        // Tự động ẩn thông báo sau 5 giây
        setTimeout(function () {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>

</html>
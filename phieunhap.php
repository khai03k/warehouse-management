<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
require_once "config.php";

$message = "";
$alert_type = "danger";

// Hàm tính tổng tiền nhập từ DONGNHAP
function calculateTongTienNhap($link, $soPN) {
    $sql = "SELECT SUM(SLNhap * GiaNhap) as total FROM DONGNHAP WHERE SoPN = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $soPN);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $result['total'] ?? 0;
}

// Xử lý thêm mới Phiếu nhập (bảng PHIEUNHAP)
if (isset($_POST['add'])) {
    $soPN = $_POST['SoPN'];
    $ngayNhap = $_POST['NgayNhap'];
    $maKho = $_POST['MaKho'];
    $soDonMua = $_POST['SoDonMua'];
    $trangThai = $_POST['TrangThai'];

    try {
        $sql = "INSERT INTO PHIEUNHAP (SoPN, NgayNhap, TongTienNhap, MaKho, SoDonMua, TrangThai) VALUES (?, ?, 0, ?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("sssss", $soPN, $ngayNhap, $maKho, $soDonMua, $trangThai);
        $stmt->execute();
        $stmt->close();
        $message = "✅ Thêm phiếu nhập thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $message = "❌ Số Phiếu nhập đã tồn tại, vui lòng nhập số khác!";
        } else {
            $message = "❌ Lỗi: " . $e->getMessage();
        }
    }
}

// Xử lý sửa Phiếu nhập
if (isset($_POST['edit'])) {
    $soPN = $_POST['SoPN'];
    $ngayNhap = $_POST['NgayNhap'];
    $maKho = $_POST['MaKho'];
    $soDonMua = $_POST['SoDonMua'];
    $trangThai = $_POST['TrangThai'];

    $tongTienNhap = calculateTongTienNhap($link, $soPN);

    $sql = "UPDATE PHIEUNHAP SET NgayNhap=?, TongTienNhap=?, MaKho=?, SoDonMua=?, TrangThai=? WHERE SoPN=?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("sdssss", $ngayNhap, $tongTienNhap, $maKho, $soDonMua, $trangThai, $soPN);
    $stmt->execute();
    $stmt->close();
    $message = "✅ Cập nhật phiếu nhập thành công!";
    $alert_type = "success";
}

// Xử lý xóa Phiếu nhập
if (isset($_POST['delete_id'])) {
    $soPN = $_POST['delete_id'];
    try {
        // Xóa dòng nhập trước
        $sql = "DELETE FROM DONGNHAP WHERE SoPN=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $soPN);
        $stmt->execute();
        $stmt->close();

        // Xóa phiếu nhập
        $sql = "DELETE FROM PHIEUNHAP WHERE SoPN=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $soPN);
        $stmt->execute();
        $stmt->close();

        $message = "🗑️ Đã xóa phiếu nhập thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        $message = "❌ Không thể xóa phiếu nhập: " . $e->getMessage();
    }
}

// Tìm kiếm
$search = $_GET['search'] ?? "";
$limit = $_GET['limit'] ?? 10;
$limit = in_array($limit, [10, 20, 50]) ? $limit : 10;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

$where = "";
if ($search != "") {
    $searchEscaped = $link->real_escape_string($search);
    $where = "WHERE pn.SoPN LIKE '%$searchEscaped%' OR k.TenKho LIKE '%$searchEscaped%' OR pn.SoDonMua LIKE '%$searchEscaped%'";
}

// Đếm tổng số phiếu nhập
$total = $link->query("SELECT COUNT(DISTINCT pn.SoPN) as total FROM PHIEUNHAP pn LEFT JOIN KHO k ON pn.MaKho = k.MaKho LEFT JOIN DONMUA dm ON pn.SoDonMua = dm.SoDonMua $where")->fetch_assoc()['total'];
$pages = ceil($total / $limit);

// Lấy danh sách phiếu nhập với chi tiết hàng hóa
$sql = "SELECT pn.SoPN, pn.NgayNhap, pn.TongTienNhap, pn.MaKho, pn.SoDonMua, pn.TrangThai, k.TenKho, GROUP_CONCAT(h.TenH SEPARATOR ', ') as DanhSachHang, GROUP_CONCAT(CONCAT(dn.SLNhap, ' ', h.DVT) SEPARATOR ', ') as SoLuongNhap, COALESCE(SUM(dn.SLNhap * dn.GiaNhap), 0) as TongTienTinhToan FROM PHIEUNHAP pn LEFT JOIN KHO k ON pn.MaKho = k.MaKho LEFT JOIN DONGNHAP dn ON pn.SoPN = dn.SoPN LEFT JOIN HANG h ON dn.MaHang = h.MaHang $where GROUP BY pn.SoPN, pn.NgayNhap, pn.TongTienNhap, pn.MaKho, pn.SoDonMua, pn.TrangThai, k.TenKho ORDER BY pn.NgayNhap DESC LIMIT ? OFFSET ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Lấy danh sách Kho cho dropdown
$khoList = $link->query("SELECT MaKho, TenKho FROM KHO ORDER BY TenKho");

// Lấy danh sách Đơn mua cho dropdown
$donMuaList = $link->query("SELECT SoDonMua FROM DONMUA ORDER BY SoDonMua");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phiếu Nhập - Quản Lý Kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 30px; }
        .card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); }
        .btn-sm { padding: 4px 10px; }
        .navbar { background: linear-gradient(135deg, #4a69bd, #6a11cb, #2575fc); }
        .navbar-brand, .nav-link, .dropdown-toggle { color: #fff !important; font-weight: 500; }
        .nav-link:hover, .dropdown-item:hover { background-color: rgba(255, 255, 255, 0.1); border-radius: 6px; }
        .table td { vertical-align: middle; }
        .badge-success { background-color: #28a745; }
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
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"> Quản lý </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="nhacungcap.php">🏭 Nhà cung cấp</a></li>
                            <li><a class="dropdown-item" href="khachhang.php">👥 Khách hàng</a></li>
                            <li><a class="dropdown-item" href="hang.php">📦 Hàng hóa</a></li>
                            <li><a class="dropdown-item" href="kho.php">🏢 Kho</a></li>
                        </ul>
                    </li>
                    <!-- Nghiệp vụ -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= basename($_SERVER['PHP_SELF'])=='phieunhap.php'?'active':'' ?>" href="#" role="button" data-bs-toggle="dropdown"> Nghiệp vụ </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="donmua.php">🛒 Đơn mua</a></li>
                            <li><a class="dropdown-item" href="dondat.php">📑 Đơn đặt</a></li>
                            <li><a class="dropdown-item <?= basename($_SERVER['PHP_SELF'])=='phieunhap.php'?'active':'' ?>" href="phieunhap.php">📥 Phiếu nhập</a></li>
                            <li><a class="dropdown-item" href="phieugiao.php">📤 Phiếu giao</a></li>
                        </ul>
                    </li>
                    <!-- Tài chính -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"> Tài chính </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="thongketonkho.php">📝 Thống kê tồn kho</a></li>
                            <li><a class="dropdown-item" href="thongkethuchi.php">🏦 Thống kê thu chi</a></li>
                        </ul>
                    </li>
                </ul>
                <!-- User info -->
                <span class="navbar-text me-3 text-light"> 👤 Xin chào, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>📥 Quản lý Phiếu Nhập</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Thêm mới</button>
        </div>

        <!-- Tìm kiếm -->
        <form class="row g-3 mb-3" method="get">
            <div class="col-md-4">
                <input class="form-control" type="search" name="search" placeholder="🔍 Tìm kiếm..." value="<?= htmlspecialchars($search) ?>">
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
                            <th>Số Phiếu Nhập</th>
                            <th>Ngày Nhập</th>
                            <th>Tổng Tiền</th>
                            <th>Kho</th>
                            <th>Đơn Mua</th>
                            <th>Trạng Thái</th>
                            <th>Danh Sách Hàng</th>
                            <th>Số Lượng</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge bg-info"><?= htmlspecialchars($row['SoPN']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['NgayNhap'])) ?></td>
                                    <td><?= number_format($row['TongTienTinhToan'], 0, ',', '.') ?> VND</td>
                                    <td><?= htmlspecialchars($row['TenKho']) ?></td>
                                    <td><?= htmlspecialchars($row['SoDonMua']) ?></td>
                                    <td><span class="badge <?= $row['TrangThai'] == 'Đã nhập' ? 'bg-success' : 'bg-warning' ?>"><?= htmlspecialchars($row['TrangThai']) ?></span></td>
                                    <td><?= htmlspecialchars($row['DanhSachHang'] ?? 'Chưa có hàng') ?></td>
                                    <td><span class="badge badge-success"><?= htmlspecialchars($row['SoLuongNhap'] ?? '0') ?></span></td>
                                    <td>
                                        <a href="phieunhap_detail.php?id=<?= urlencode($row['SoPN']) ?>" class="btn btn-info btn-sm"> 👁️ Chi tiết </a>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                                            data-so="<?= htmlspecialchars($row['SoPN']) ?>" 
                                            data-ngay="<?= htmlspecialchars($row['NgayNhap']) ?>" 
                                            data-kho="<?= htmlspecialchars($row['MaKho']) ?>" 
                                            data-don="<?= htmlspecialchars($row['SoDonMua']) ?>" 
                                            data-trangthai="<?= htmlspecialchars($row['TrangThai']) ?>"> ✏️ Sửa </button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= htmlspecialchars($row['SoPN']) ?>"> 🗑️ Xóa </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">Không có dữ liệu</td>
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
                                <a class="page-link" href="?page=<?= $page - 1 ?>&limit=<?= $limit ?>&search=<?= htmlspecialchars($search) ?>">«</a>
                            </li>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&limit=<?= $limit ?>&search=<?= htmlspecialchars($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($page < $pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?>&limit=<?= $limit ?>&search=<?= htmlspecialchars($search) ?>">»</a>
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
                    <h5 class="modal-title">➕ Thêm Phiếu Nhập Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Số Phiếu Nhập <span class="text-danger">*</span></label>
                        <input type="text" name="SoPN" class="form-control" required placeholder="Ví dụ: PN001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Nhập <span class="text-danger">*</span></label>
                        <input type="date" name="NgayNhap" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kho <span class="text-danger">*</span></label>
                        <select name="MaKho" class="form-select" required>
                            <option value="">-- Chọn kho --</option>
                            <?php $khoList->data_seek(0); while ($kho = $khoList->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($kho['MaKho']) ?>"><?= htmlspecialchars($kho['TenKho']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn Mua <span class="text-danger">*</span></label>
                        <select name="SoDonMua" class="form-select" required>
                            <option value="">-- Chọn đơn mua --</option>
                            <?php $donMuaList->data_seek(0); while ($don = $donMuaList->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($don['SoDonMua']) ?>"><?= htmlspecialchars($don['SoDonMua']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng Thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" class="form-select" required>
                            <option value="Đã nhập">Đã nhập</option>
                            <option value="Chờ nhập">Chờ nhập</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <small>💡 Tổng tiền nhập sẽ được tính tự động dựa trên chi tiết hàng hóa. Sau khi thêm phiếu nhập, bạn có thể thêm chi tiết tại trang Chi tiết phiếu nhập.</small>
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
                    <h5 class="modal-title">✏️ Sửa Thông Tin Phiếu Nhập</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="SoPN" id="editSo">
                    <div class="mb-3">
                        <label class="form-label">Số Phiếu Nhập</label>
                        <input type="text" class="form-control" id="editSoDisplay" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Nhập <span class="text-danger">*</span></label>
                        <input type="date" name="NgayNhap" id="editNgay" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kho <span class="text-danger">*</span></label>
                        <select name="MaKho" id="editKho" class="form-select" required>
                            <option value="">-- Chọn kho --</option>
                            <?php $khoList->data_seek(0); while ($kho = $khoList->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($kho['MaKho']) ?>"><?= htmlspecialchars($kho['TenKho']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn Mua <span class="text-danger">*</span></label>
                        <select name="SoDonMua" id="editDon" class="form-select" required>
                            <option value="">-- Chọn đơn mua --</option>
                            <?php $donMuaList->data_seek(0); while ($don = $donMuaList->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($don['SoDonMua']) ?>"><?= htmlspecialchars($don['SoDonMua']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng Thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" id="editTrangThai" class="form-select" required>
                            <option value="Đã nhập">Đã nhập</option>
                            <option value="Chờ nhập">Chờ nhập</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <small>💡 Tổng tiền nhập sẽ được tính tự động dựa trên chi tiết hàng hóa.</small>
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
                    <p class="mb-0">Bạn có chắc chắn muốn xóa <b>Phiếu nhập</b> này không?</p>
                    <p class="text-danger mb-0"><small>⚠️ Hành động này sẽ xóa cả chi tiết hàng hóa trong phiếu!</small></p>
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
        document.getElementById('editModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const so = button.getAttribute('data-so');
            document.getElementById('editSo').value = so;
            document.getElementById('editSoDisplay').value = so;
            document.getElementById('editNgay').value = button.getAttribute('data-ngay');
            document.getElementById('editKho').value = button.getAttribute('data-kho');
            document.getElementById('editDon').value = button.getAttribute('data-don');
            document.getElementById('editTrangThai').value = button.getAttribute('data-trangthai');
        });

        // Truyền dữ liệu vào modal xóa
        document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteId').value = button.getAttribute('data-id');
        });

        // Tự động ẩn thông báo sau 5 giây
        setTimeout(function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
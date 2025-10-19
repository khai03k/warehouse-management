<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
require_once "config.php";

$message = "";
$alert_type = "danger";

// Hàm tính tổng tiền giao từ DONGGIAO
function calculateTongTienGiao($link, $soPG) {
    $sql = "SELECT SUM(SLGiao * GiaGiao) as total FROM DONGGIAO WHERE SoPG = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $soPG);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $result['total'] ?? 0;
}

// Xử lý thêm mới Phiếu giao
if (isset($_POST['add'])) {
    $soPG = $_POST['SoPG'];
    $ngayGiao = $_POST['NgayGiao'];
    $maKho = $_POST['MaKho'];
    $soDonDat = $_POST['SoDonDat'];
    $trangThai = $_POST['TrangThai'];

    try {
        $sql = "INSERT INTO PHIEUGIAO (SoPG, NgayGiao, TongTienGiao, MaKho, SoDonDat, TrangThai) VALUES (?, ?, 0, ?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("sssss", $soPG, $ngayGiao, $maKho, $soDonDat, $trangThai);
        $stmt->execute();
        $stmt->close();
        $message = "✅ Thêm phiếu giao thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $message = "❌ Số Phiếu giao đã tồn tại, vui lòng nhập số khác!";
        } else {
            $message = "❌ Lỗi: " . $e->getMessage();
        }
    }
}

// Xử lý sửa Phiếu giao
if (isset($_POST['edit'])) {
    $soPG = $_POST['SoPG'];
    $ngayGiao = $_POST['NgayGiao'];
    $maKho = $_POST['MaKho'];
    $soDonDat = $_POST['SoDonDat'];
    $trangThai = $_POST['TrangThai'];

    $tongTienGiao = calculateTongTienGiao($link, $soPG);

    $sql = "UPDATE PHIEUGIAO SET NgayGiao=?, TongTienGiao=?, MaKho=?, SoDonDat=?, TrangThai=? WHERE SoPG=?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("sdssss", $ngayGiao, $tongTienGiao, $maKho, $soDonDat, $trangThai, $soPG);
    $stmt->execute();
    $stmt->close();
    $message = "✅ Cập nhật phiếu giao thành công!";
    $alert_type = "success";
}

// Xử lý xóa Phiếu giao
if (isset($_POST['delete_id'])) {
    $soPG = $_POST['delete_id'];
    try {
        // Xóa dòng giao trước
        $sql = "DELETE FROM DONGGIAO WHERE SoPG=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $soPG);
        $stmt->execute();
        $stmt->close();

        // Xóa phiếu giao
        $sql = "DELETE FROM PHIEUGIAO WHERE SoPG=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("s", $soPG);
        $stmt->execute();
        $stmt->close();

        $message = "🗑️ Đã xóa phiếu giao thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        $message = "❌ Không thể xóa phiếu giao: " . $e->getMessage();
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
    $where = "WHERE pg.SoPG LIKE '%$searchEscaped%' OR k.TenKho LIKE '%$searchEscaped%' OR pg.SoDonDat LIKE '%$searchEscaped%'";
}

// Đếm tổng số phiếu giao
$total = $link->query("SELECT COUNT(DISTINCT pg.SoPG) as total FROM PHIEUGIAO pg LEFT JOIN KHO k ON pg.MaKho = k.MaKho LEFT JOIN DONDAT dd ON pg.SoDonDat = dd.SoDonDat $where")->fetch_assoc()['total'];
$pages = ceil($total / $limit);

// Lấy danh sách phiếu giao với chi tiết hàng hóa
$sql = "SELECT pg.SoPG, pg.NgayGiao, pg.TongTienGiao, pg.MaKho, pg.SoDonDat, pg.TrangThai, k.TenKho, GROUP_CONCAT(h.TenH SEPARATOR ', ') as DanhSachHang, GROUP_CONCAT(CONCAT(dg.SLGiao, ' ', h.DVT) SEPARATOR ', ') as SoLuongGiao, COALESCE(SUM(dg.SLGiao * dg.GiaGiao), 0) as TongTienTinhToan FROM PHIEUGIAO pg LEFT JOIN KHO k ON pg.MaKho = k.MaKho LEFT JOIN DONGGIAO dg ON pg.SoPG = dg.SoPG LEFT JOIN HANG h ON dg.MaHang = h.MaHang $where GROUP BY pg.SoPG, pg.NgayGiao, pg.TongTienGiao, pg.MaKho, pg.SoDonDat, pg.TrangThai, k.TenKho ORDER BY pg.NgayGiao DESC LIMIT ? OFFSET ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Lấy danh sách Kho cho dropdown
$khoList = $link->query("SELECT MaKho, TenKho FROM KHO ORDER BY TenKho");

// Lấy danh sách Đơn đặt cho dropdown
$donDatList = $link->query("SELECT SoDonDat FROM DONDAT ORDER BY SoDonDat");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phiếu Giao - Quản Lý Kho</title>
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
                        <a class="nav-link dropdown-toggle <?php echo basename($_SERVER['PHP_SELF']) == 'phieugiao.php' ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown"> Nghiệp vụ </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="donmua.php">🛒 Đơn mua</a></li>
                            <li><a class="dropdown-item" href="dondat.php">📑 Đơn đặt</a></li>
                            <li><a class="dropdown-item" href="phieunhap.php">📥 Phiếu nhập</a></li>
                            <li><a class="dropdown-item <?php echo basename($_SERVER['PHP_SELF']) == 'phieugiao.php' ? 'active' : ''; ?>" href="phieugiao.php">📤 Phiếu giao</a></li>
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
            <h2>📤 Quản lý Phiếu Giao</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Thêm mới</button>
        </div>

        <!-- Tìm kiếm -->
        <form class="row g-3 mb-3" method="get">
            <div class="col-md-4">
                <input class="form-control" type="search" name="search" placeholder="🔍 Tìm kiếm..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <select name="limit" class="form-select" onchange="this.form.submit()">
                    <option value="10" <?php echo $limit == 10 ? 'selected' : ''; ?>>10</option>
                    <option value="20" <?php echo $limit == 20 ? 'selected' : ''; ?>>20</option>
                    <option value="50" <?php echo $limit == 50 ? 'selected' : ''; ?>>50</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary" type="submit">Tìm</button>
            </div>
        </form>

        <!-- Thông báo -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Bảng danh sách -->
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Số Phiếu Giao</th>
                            <th>Ngày Giao</th>
                            <th>Tổng Tiền</th>
                            <th>Kho</th>
                            <th>Đơn Đặt</th>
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
                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($row['SoPG']); ?></span></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['NgayGiao'])); ?></td>
                                    <td><?php echo number_format($row['TongTienTinhToan'], 0, ',', '.'); ?> VND</td>
                                    <td><?php echo htmlspecialchars($row['TenKho']); ?></td>
                                    <td><?php echo htmlspecialchars($row['SoDonDat']); ?></td>
                                    <td><span class="badge <?php echo $row['TrangThai'] == 'Đã giao' ? 'bg-success' : 'bg-warning'; ?>"><?php echo htmlspecialchars($row['TrangThai']); ?></span></td>
                                    <td><?php echo htmlspecialchars($row['DanhSachHang'] ?? 'Chưa có hàng'); ?></td>
                                    <td><span class="badge badge-success"><?php echo htmlspecialchars($row['SoLuongGiao'] ?? '0'); ?></span></td>
                                    <td>
                                        <a href="phieugiao_detail.php?id=<?php echo urlencode($row['SoPG']); ?>" class="btn btn-info btn-sm"> 👁️ Chi tiết </a>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                                            data-so="<?php echo htmlspecialchars($row['SoPG']); ?>" 
                                            data-ngay="<?php echo htmlspecialchars($row['NgayGiao']); ?>" 
                                            data-kho="<?php echo htmlspecialchars($row['MaKho']); ?>" 
                                            data-don="<?php echo htmlspecialchars($row['SoDonDat']); ?>" 
                                            data-trangthai="<?php echo htmlspecialchars($row['TrangThai']); ?>"> ✏️ Sửa </button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo htmlspecialchars($row['SoPG']); ?>"> 🗑️ Xóa </button>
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
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&limit=<?php echo $limit; ?>&search=<?php echo htmlspecialchars($search); ?>">«</a>
                            </li>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&limit=<?php echo $limit; ?>&search=<?php echo htmlspecialchars($search); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($page < $pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&limit=<?php echo $limit; ?>&search=<?php echo htmlspecialchars($search); ?>">»</a>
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
                    <h5 class="modal-title">➕ Thêm Phiếu Giao Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Số Phiếu Giao <span class="text-danger">*</span></label>
                        <input type="text" name="SoPG" class="form-control" required placeholder="Ví dụ: PG001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Giao <span class="text-danger">*</span></label>
                        <input type="date" name="NgayGiao" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kho <span class="text-danger">*</span></label>
                        <select name="MaKho" class="form-select" required>
                            <option value="">-- Chọn kho --</option>
                            <?php $khoList->data_seek(0); while ($kho = $khoList->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($kho['MaKho']); ?>"><?php echo htmlspecialchars($kho['TenKho']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn Đặt <span class="text-danger">*</span></label>
                        <select name="SoDonDat" class="form-select" required>
                            <option value="">-- Chọn đơn đặt --</option>
                            <?php $donDatList->data_seek(0); while ($don = $donDatList->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($don['SoDonDat']); ?>"><?php echo htmlspecialchars($don['SoDonDat']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng Thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" class="form-select" required>
                            <option value="Đã giao">Đã giao</option>
                            <option value="Chờ giao">Chờ giao</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <small>💡 Tổng tiền giao sẽ được tính tự động dựa trên chi tiết hàng hóa. Sau khi thêm phiếu giao, bạn có thể thêm chi tiết tại trang Chi tiết phiếu giao.</small>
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
                    <h5 class="modal-title">✏️ Sửa Thông Tin Phiếu Giao</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="SoPG" id="editSo">
                    <div class="mb-3">
                        <label class="form-label">Số Phiếu Giao</label>
                        <input type="text" class="form-control" id="editSoDisplay" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Giao <span class="text-danger">*</span></label>
                        <input type="date" name="NgayGiao" id="editNgay" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kho <span class="text-danger">*</span></label>
                        <select name="MaKho" id="editKho" class="form-select" required>
                            <option value="">-- Chọn kho --</option>
                            <?php $khoList->data_seek(0); while ($kho = $khoList->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($kho['MaKho']); ?>"><?php echo htmlspecialchars($kho['TenKho']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn Đặt <span class="text-danger">*</span></label>
                        <select name="SoDonDat" id="editDon" class="form-select" required>
                            <option value="">-- Chọn đơn đặt --</option>
                            <?php $donDatList->data_seek(0); while ($don = $donDatList->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($don['SoDonDat']); ?>"><?php echo htmlspecialchars($don['SoDonDat']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng Thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" id="editTrangThai" class="form-select" required>
                            <option value="Đã giao">Đã giao</option>
                            <option value="Chờ giao">Chờ giao</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <small>💡 Tổng tiền giao sẽ được tính tự động dựa trên chi tiết hàng hóa.</small>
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
                    <p class="mb-0">Bạn có chắc chắn muốn xóa <b>Phiếu giao</b> này không?</p>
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
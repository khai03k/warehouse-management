<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
require_once "config.php";

$message = "";
$alert_type = "danger";
$soPN = $_GET['id'] ?? '';

if (empty($soPN)) {
    header("location: phieunhap.php");
    exit;
}

// Lấy thông tin phiếu nhập với prepared statement
$sql = "SELECT pn.*, k.TenKho, dm.SoDonMua FROM PHIEUNHAP pn 
        LEFT JOIN KHO k ON pn.MaKho = k.MaKho 
        LEFT JOIN DONMUA dm ON pn.SoDonMua = dm.SoDonMua 
        WHERE pn.SoPN = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $soPN);
$stmt->execute();
$phieuNhapInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$phieuNhapInfo) {
    header("location: phieunhap.php");
    exit;
}

// Hàm tính tổng tiền nhập từ DONGNHAP và cập nhật PHIEUNHAP
function updateTongTienNhap($link, $soPN) {
    $sql = "SELECT SUM(SLNhap * GiaNhap) as total FROM DONGNHAP WHERE SoPN = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $soPN);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $tongTienNhap = $result['total'] ?? 0;
    $sql = "UPDATE PHIEUNHAP SET TongTienNhap = ? WHERE SoPN = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ds", $tongTienNhap, $soPN);
    $stmt->execute();
    $stmt->close();
    return $tongTienNhap;
}

// Kiểm tra trạng thái phiếu nhập
$isEditable = $phieuNhapInfo['TrangThai'] !== 'Đã nhập';

// Xử lý thêm hàng vào phiếu
if ($isEditable && isset($_POST['add'])) {
    $maHang = $_POST['MaHang'];
    $slNhap = (int)$_POST['SLNhap'];
    $giaNhap = (int)$_POST['GiaNhap'];

    if ($slNhap <= 0 || $giaNhap < 0) {
        $message = "❌ Số lượng nhập phải lớn hơn 0 và giá nhập không được âm!";
    } else {
        try {
            $sql = "INSERT INTO DONGNHAP (SoPN, MaHang, SLNhap, GiaNhap) VALUES (?, ?, ?, ?)";
            $stmt = $link->prepare($sql);
            $stmt->bind_param("ssii", $soPN, $maHang, $slNhap, $giaNhap);
            $stmt->execute();
            $stmt->close();
            
            // Cập nhật tổng tiền nhập
            updateTongTienNhap($link, $soPN);
            
            $message = "✅ Thêm hàng hóa vào phiếu thành công!";
            $alert_type = "success";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $message = "❌ Hàng hóa này đã có trong phiếu!";
            } else {
                $message = "❌ Lỗi: " . $e->getMessage();
            }
        }
    }
}

// Xử lý sửa số lượng và giá
if ($isEditable && isset($_POST['edit'])) {
    $maHang = $_POST['MaHang'];
    $slNhap = (int)$_POST['SLNhap'];
    $giaNhap = (int)$_POST['GiaNhap'];

    if ($slNhap <= 0 || $giaNhap < 0) {
        $message = "❌ Số lượng nhập phải lớn hơn 0 và giá nhập không được âm!";
    } else {
        $sql = "UPDATE DONGNHAP SET SLNhap=?, GiaNhap=? WHERE SoPN=? AND MaHang=?";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("iiss", $slNhap, $giaNhap, $soPN, $maHang);
        $stmt->execute();
        $stmt->close();
        
        // Cập nhật tổng tiền nhập
        updateTongTienNhap($link, $soPN);
        
        $message = "✅ Cập nhật thông tin thành công!";
        $alert_type = "success";
    }
}

// Xử lý xóa
if ($isEditable && isset($_POST['delete_hang'])) {
    $maHang = $_POST['delete_hang'];
    
    $sql = "DELETE FROM DONGNHAP WHERE SoPN=? AND MaHang=?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ss", $soPN, $maHang);
    $stmt->execute();
    $stmt->close();
    
    // Cập nhật tổng tiền nhập
    updateTongTienNhap($link, $soPN);
    
    $message = "🗑️ Đã xóa hàng hóa khỏi phiếu!";
    $alert_type = "success";
}

// Lấy danh sách hàng trong phiếu
$sql = "SELECT dn.*, h.TenH, h.DVT 
        FROM DONGNHAP dn
        INNER JOIN HANG h ON dn.MaHang = h.MaHang
        WHERE dn.SoPN = ?
        ORDER BY h.TenH";
$stmt = $link->prepare($sql);
$stmt->bind_param("s", $soPN);
$stmt->execute();
$chiTiet = $stmt->get_result();
$stmt->close();

// Lấy danh sách hàng hóa cho dropdown
$hangList = $link->query("SELECT MaHang, TenH, DVT FROM HANG ORDER BY TenH");

// Cập nhật TongTienNhap để hiển thị
$phieuNhapInfo['TongTienNhap'] = updateTongTienNhap($link, $soPN);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Phiếu Nhập - <?= htmlspecialchars($soPN) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 30px; }
        .card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); }
        .info-card { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 20px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
        }
        .table td { vertical-align: middle; }
        .navbar { background: linear-gradient(135deg, #4a69bd, #6a11cb, #2575fc); }
        .navbar-brand, .nav-link, .dropdown-toggle { color: #fff !important; font-weight: 500; }
        .nav-link:hover, .dropdown-item:hover { background-color: rgba(255, 255, 255, 0.1); border-radius: 6px; }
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
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"> Nghiệp vụ </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="donmua.php">🛒 Đơn mua</a></li>
                            <li><a class="dropdown-item" href="dondat.php">📑 Đơn đặt</a></li>
                            <li><a class="dropdown-item active" href="phieunhap.php">📥 Phiếu nhập</a></li>
                            <li><a class="dropdown-item" href="phieugiao.php">📤 Phiếu giao</a></li>
                        </ul>
                    </li>
                    <!-- Tài chính -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"> Tài chính </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="thongketonkho.php">📝 Thống kê tồn kho</a></li>
                            <li><a class="dropdown-item" href="thongkethuchi">🏦 Thống kê thu chi</a></li>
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
        <div class="mb-3">
            <a href="phieunhap.php" class="btn btn-secondary">← Quay lại danh sách</a>
        </div>

        <!-- Thông tin phiếu nhập -->
        <div class="info-card">
            <h3>📋 Thông Tin Phiếu Nhập</h3>
            <div class="row mt-3">
                <div class="col-md-3">
                    <strong>Số Phiếu Nhập:</strong><br>
                    <h5><?php echo htmlspecialchars($phieuNhapInfo['SoPN']); ?></h5>
                </div>
                <div class="col-md-3">
                    <strong>Ngày Nhập:</strong><br>
                    <h5><?php echo date('d/m/Y', strtotime($phieuNhapInfo['NgayNhap'])); ?></h5>
                </div>
                <div class="col-md-3">
                    <strong>Tổng Tiền Nhập:</strong><br>
                    <h5><?php echo number_format($phieuNhapInfo['TongTienNhap'], 0, ',', '.'); ?> VND</h5>
                </div>
                <div class="col-md-3">
                    <strong>Kho:</strong><br>
                    <h5><?php echo htmlspecialchars($phieuNhapInfo['TenKho']); ?></h5>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <strong>Đơn Mua:</strong><br>
                    <h5><?php echo htmlspecialchars($phieuNhapInfo['SoDonMua']); ?></h5>
                </div>
                <div class="col-md-6">
                    <strong>Trạng Thái:</strong><br>
                    <h5><span class="badge <?php echo $phieuNhapInfo['TrangThai'] == 'Đã nhập' ? 'bg-success' : 'bg-warning'; ?>"><?php echo htmlspecialchars($phieuNhapInfo['TrangThai']); ?></span></h5>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>📦 Chi Tiết Hàng Hóa</h4>
            <?php if ($isEditable): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Thêm hàng</button>
            <?php else: ?>
                <span class="text-muted">Phiếu đã nhập, không thể thêm hàng hóa</span>
            <?php endif; ?>
        </div>

        <!-- Thông báo -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Bảng chi tiết -->
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Mã Hàng</th>
                            <th>Tên Hàng Hóa</th>
                            <th>Số Lượng Nhập</th>
                            <th>Giá Nhập</th>
                            <th>Đơn Vị Tính</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($chiTiet->num_rows > 0): ?>
                            <?php 
                            $tongSL = 0;
                            $tongTien = 0;
                            while ($row = $chiTiet->fetch_assoc()): 
                                $tongSL += $row['SLNhap'];
                                $tongTien += $row['SLNhap'] * $row['GiaNhap'];
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['MaHang']); ?></td>
                                    <td><?php echo htmlspecialchars($row['TenH']); ?></td>
                                    <td><span class="badge bg-success"><?php echo number_format($row['SLNhap']); ?></span></td>
                                    <td><?php echo number_format($row['GiaNhap'], 0, ',', '.'); ?> VND</td>
                                    <td><?php echo htmlspecialchars($row['DVT']); ?></td>
                                    <td>
                                        <?php if ($isEditable): ?>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editModal" 
                                                data-ma="<?php echo htmlspecialchars($row['MaHang']); ?>"
                                                data-ten="<?php echo htmlspecialchars($row['TenH']); ?>"
                                                data-sl="<?php echo htmlspecialchars($row['SLNhap']); ?>"
                                                data-gia="<?php echo htmlspecialchars($row['GiaNhap']); ?>">
                                                ✏️ Sửa
                                            </button>

                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-id="<?php echo htmlspecialchars($row['MaHang']); ?>"
                                                data-ten="<?php echo htmlspecialchars($row['TenH']); ?>">
                                                🗑️ Xóa
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted">Không thể chỉnh sửa</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <tr class="table-info">
                                <td colspan="2" class="text-end"><strong>Tổng cộng:</strong></td>
                                <td><strong><?php echo number_format($tongSL); ?></strong></td>
                                <td><strong><?php echo number_format($tongTien, 0, ',', '.'); ?> VND</strong></td>
                                <td colspan="2"></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Chưa có hàng hóa trong phiếu</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal thêm hàng -->
    <?php if ($isEditable): ?>
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">➕ Thêm Hàng Hóa Vào Phiếu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Hàng Hóa <span class="text-danger">*</span></label>
                        <select name="MaHang" class="form-select" required>
                            <option value="">-- Chọn hàng hóa --</option>
                            <?php 
                            $hangList->data_seek(0);
                            while ($hang = $hangList->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($hang['MaHang']); ?>">
                                    <?php echo htmlspecialchars($hang['TenH'] . ' (' . $hang['DVT'] . ')'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Lượng Nhập <span class="text-danger">*</span></label>
                        <input type="number" name="SLNhap" class="form-control" required min="1" placeholder="Nhập số lượng">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá Nhập <span class="text-danger">*</span></label>
                        <input type="number" name="GiaNhap" class="form-control" required min="0" placeholder="Nhập giá nhập">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add" class="btn btn-success">💾 Lưu</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Modal sửa -->
    <?php if ($isEditable): ?>
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">✏️ Sửa Thông Tin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="MaHang" id="editMa">
                    <div class="mb-3">
                        <label class="form-label">Tên Hàng Hóa</label>
                        <input type="text" class="form-control" id="editTen" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Lượng Nhập <span class="text-danger">*</span></label>
                        <input type="number" name="SLNhap" id="editSL" class="form-control" required min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá Nhập <span class="text-danger">*</span></label>
                        <input type="number" name="GiaNhap" id="editGia" class="form-control" required min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-success">💾 Lưu thay đổi</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Modal xóa -->
    <?php if ($isEditable): ?>
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">⚠️ X Ang nhận Xác nhận xóa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="delete_hang" id="deleteId">
                    <p class="mb-0">Bạn có chắc chắn muốn xóa hàng hóa <b id="deleteTen"></b> khỏi phiếu không?</p>
                    <p class="text-danger mb-0"><small>⚠️ Hành động này không thể hoàn tác!</small></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">🗑️ Xóa</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Truyền dữ liệu vào modal sửa
        document.getElementById('editModal')?.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('editMa').value = button.getAttribute('data-ma');
            document.getElementById('editTen').value = button.getAttribute('data-ten');
            document.getElementById('editSL').value = button.getAttribute('data-sl');
            document.getElementById('editGia').value = button.getAttribute('data-gia');
        });

        // Truyền dữ liệu vào modal xóa
        document.getElementById('deleteModal')?.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteId').value = button.getAttribute('data-id');
            document.getElementById('deleteTen').textContent = button.getAttribute('data-ten');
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
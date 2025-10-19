<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
require_once "config.php";

$message = "";
$alert_type = "danger";
$soDonDat = $_GET['id'] ?? '';

if (empty($soDonDat)) {
    header("location: dondat.php");
    exit;
}

// Lấy thông tin đơn đặt
$donDatInfo = $link->query("SELECT dd.*, kh.TenKH, kh.DiaChi, kh.DienThoai 
    FROM DONDAT dd 
    LEFT JOIN KHACHHANG kh ON dd.MaKH = kh.MaKH 
    WHERE dd.SoDonDat = '$soDonDat'")->fetch_assoc();

if (!$donDatInfo) {
    header("location: dondat.php");
    exit;
}

// Xử lý thêm hàng
if (isset($_POST['add'])) {
    $maHang = $_POST['MaHang'];
    $slDat = $_POST['SLDat'];

    try {
        $sql = "INSERT INTO DONGDAT (SoDonDat, MaHang, SLDat) VALUES (?, ?, ?)";
        $stmt = $link->prepare($sql);
        $stmt->bind_param("ssi", $soDonDat, $maHang, $slDat);
        $stmt->execute();
        $stmt->close();
        $message = "✅ Thêm hàng vào đơn đặt thành công!";
        $alert_type = "success";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $message = "❌ Hàng hóa này đã có trong đơn!";
        } else {
            $message = "❌ Lỗi: " . $e->getMessage();
        }
    }
}

// Xử lý sửa số lượng
if (isset($_POST['edit'])) {
    $maHang = $_POST['MaHang'];
    $slDat = $_POST['SLDat'];

    $sql = "UPDATE DONGDAT SET SLDat=? WHERE SoDonDat=? AND MaHang=?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("iss", $slDat, $soDonDat, $maHang);
    $stmt->execute();
    $stmt->close();
    $message = "✅ Cập nhật số lượng thành công!";
    $alert_type = "success";
}

// Xử lý xóa hàng
if (isset($_POST['delete_hang'])) {
    $maHang = $_POST['delete_hang'];

    $sql = "DELETE FROM DONGDAT WHERE SoDonDat=? AND MaHang=?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("ss", $soDonDat, $maHang);
    $stmt->execute();
    $stmt->close();
    $message = "🗑️ Đã xóa hàng hóa khỏi đơn!";
    $alert_type = "success";
}

// Lấy chi tiết hàng hóa trong đơn đặt
$chiTiet = $link->query("SELECT dd.*, h.TenH, h.DVT 
    FROM DONGDAT dd
    INNER JOIN HANG h ON dd.MaHang = h.MaHang
    WHERE dd.SoDonDat = '$soDonDat'
    ORDER BY h.TenH");

// Lấy danh sách hàng hóa cho dropdown
$hangList = $link->query("SELECT MaHang, TenH, DVT FROM HANG ORDER BY TenH");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Đơn Đặt - <?= $soDonDat ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 30px; }
        .card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .table td { vertical-align: middle; }
    </style>
</head>

<body>
    <div class="container">
        <div class="mb-3">
            <a href="dondat.php" class="btn btn-secondary">← Quay lại danh sách</a>
        </div>

        <!-- Thông tin đơn đặt -->
        <div class="info-card">
            <h3>📄 Thông Tin Đơn Đặt</h3>
            <div class="row mt-3">
                <div class="col-md-3">
                    <strong>Số Đơn Đặt:</strong><br>
                    <h5><?= htmlspecialchars($donDatInfo['SoDonDat']) ?></h5>
                </div>
                <div class="col-md-3">
                    <strong>Ngày Đặt:</strong><br>
                    <h5><?= date('d/m/Y', strtotime($donDatInfo['NgayDat'])) ?></h5>
                </div>
                <div class="col-md-6">
                    <strong>Khách Hàng:</strong><br>
                    <h5><?= htmlspecialchars($donDatInfo['TenKH']) ?> (<?= htmlspecialchars($donDatInfo['DienThoai']) ?>)</h5>
                    <small><?= htmlspecialchars($donDatInfo['DiaChi']) ?></small>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>📦 Chi Tiết Hàng Hóa</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Thêm hàng</button>
        </div>

        <!-- Thông báo -->
        <?php if ($message): ?>
            <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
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
                            <th>Số Lượng Đặt</th>
                            <th>Đơn Vị Tính</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($chiTiet->num_rows > 0): ?>
                            <?php $tongSL = 0;
                            while ($row = $chiTiet->fetch_assoc()):
                                $tongSL += $row['SLDat']; ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['MaHang']) ?></td>
                                    <td><?= htmlspecialchars($row['TenH']) ?></td>
                                    <td><span class="badge bg-success"><?= number_format($row['SLDat']) ?></span></td>
                                    <td><?= htmlspecialchars($row['DVT']) ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-ma="<?= htmlspecialchars($row['MaHang']) ?>"
                                            data-ten="<?= htmlspecialchars($row['TenH']) ?>"
                                            data-sl="<?= htmlspecialchars($row['SLDat']) ?>">
                                            ✏️ Sửa
                                        </button>

                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="<?= htmlspecialchars($row['MaHang']) ?>"
                                            data-ten="<?= htmlspecialchars($row['TenH']) ?>">
                                            🗑️ Xóa
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <tr class="table-info">
                                <td colspan="2" class="text-end"><strong>Tổng cộng:</strong></td>
                                <td colspan="3"><strong><?= number_format($tongSL) ?> sản phẩm</strong></td>
                            </tr>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">Chưa có hàng hóa trong đơn</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal thêm hàng -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">➕ Thêm Hàng Hóa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Hàng Hóa</label>
                        <select name="MaHang" class="form-select" required>
                            <option value="">-- Chọn hàng hóa --</option>
                            <?php $hangList->data_seek(0);
                            while ($hang = $hangList->fetch_assoc()): ?>
                                <option value="<?= $hang['MaHang'] ?>"><?= htmlspecialchars($hang['TenH']) ?> (<?= htmlspecialchars($hang['DVT']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Lượng Đặt</label>
                        <input type="number" name="SLDat" class="form-control" min="1" required>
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
                    <h5 class="modal-title">✏️ Sửa Số Lượng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="MaHang" id="editMa">
                    <div class="mb-3">
                        <label class="form-label">Tên Hàng</label>
                        <input type="text" id="editTen" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Lượng</label>
                        <input type="number" name="SLDat" id="editSL" class="form-control" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-success">💾 Lưu</button>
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
                    <input type="hidden" name="delete_hang" id="deleteId">
                    <p>Bạn có chắc muốn xóa <b id="deleteTen"></b> khỏi đơn?</p>
                    <p class="text-danger"><small>Hành động này không thể hoàn tác!</small></p>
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
            document.getElementById('editMa').value = button.getAttribute('data-ma');
            document.getElementById('editTen').value = button.getAttribute('data-ten');
            document.getElementById('editSL').value = button.getAttribute('data-sl');
        });

        // Truyền dữ liệu vào modal xóa
        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('deleteId').value = button.getAttribute('data-id');
            document.getElementById('deleteTen').textContent = button.getAttribute('data-ten');
        });

        // Tự động ẩn thông báo
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => new bootstrap.Alert(el).close());
        }, 5000);
    </script>
</body>
</html>

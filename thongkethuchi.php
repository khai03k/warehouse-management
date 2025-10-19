<?php
// Kết nối database
$host = '127.0.0.1';
$dbname = 'doan';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Kết nối database thất bại: " . $e->getMessage());
}

// Xử lý bộ lọc từ GET
$makho = isset($_GET['makho']) ? $_GET['makho'] : '';
$thang = isset($_GET['thang']) ? (int)$_GET['thang'] : 0;
$nam = isset($_GET['nam']) ? (int)$_GET['nam'] : date('Y');
$mahang = isset($_GET['mahang']) ? $_GET['mahang'] : '';

// Lấy danh sách kho
$stmt_kho = $pdo->query("SELECT MaKho, TenKho FROM kho ORDER BY MaKho");
$khos = $stmt_kho->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách hàng hóa
$stmt_hang = $pdo->query("SELECT MaHang, TenH FROM hang ORDER BY MaHang");
$hangs = $stmt_hang->fetchAll(PDO::FETCH_ASSOC);

// Query thống kê chi (từ phiếu nhập)
$sql_chi = "
    SELECT 
        h.MaHang,
        h.TenH,
        k.MaKho,
        k.TenKho,
        MONTH(pn.NgayNhap) as Thang,
        YEAR(pn.NgayNhap) as Nam,
        SUM(dn.SLNhap) as TongSLNhap,
        AVG(dn.GiaNhap) as GiaNhapTB,
        SUM(dn.SLNhap * dn.GiaNhap) as TongChiPhi
    FROM dongnhap dn
    INNER JOIN phieunhap pn ON dn.SoPN = pn.SoPN
    INNER JOIN kho k ON pn.MaKho = k.MaKho
    INNER JOIN hang h ON dn.MaHang = h.MaHang
    WHERE 1=1
";

$params_chi = [];

if ($makho) {
    $sql_chi .= " AND k.MaKho = :makho";
    $params_chi[':makho'] = $makho;
}

if ($thang > 0) {
    $sql_chi .= " AND MONTH(pn.NgayNhap) = :thang";
    $params_chi[':thang'] = $thang;
}

if ($nam > 0) {
    $sql_chi .= " AND YEAR(pn.NgayNhap) = :nam";
    $params_chi[':nam'] = $nam;
}

if ($mahang) {
    $sql_chi .= " AND h.MaHang = :mahang";
    $params_chi[':mahang'] = $mahang;
}

$sql_chi .= " GROUP BY h.MaHang, k.MaKho, MONTH(pn.NgayNhap), YEAR(pn.NgayNhap)
              ORDER BY Nam DESC, Thang DESC, TongChiPhi DESC";

$stmt_chi = $pdo->prepare($sql_chi);
$stmt_chi->execute($params_chi);
$results_chi = $stmt_chi->fetchAll(PDO::FETCH_ASSOC);

// Query thống kê thu (từ phiếu giao)
$sql_thu = "
    SELECT 
        h.MaHang,
        h.TenH,
        k.MaKho,
        k.TenKho,
        MONTH(pg.NgayGiao) as Thang,
        YEAR(pg.NgayGiao) as Nam,
        SUM(dg.SLGiao) as TongSLGiao,
        AVG(dg.GiaGiao) as GiaGiaoTB,
        SUM(dg.SLGiao * dg.GiaGiao) as TongDoanhThu
    FROM donggiao dg
    INNER JOIN phieugiao pg ON dg.SoPG = pg.SoPG
    INNER JOIN kho k ON pg.MaKho = k.MaKho
    INNER JOIN hang h ON dg.MaHang = h.MaHang
    WHERE 1=1
";

$params_thu = [];

if ($makho) {
    $sql_thu .= " AND k.MaKho = :makho";
    $params_thu[':makho'] = $makho;
}

if ($thang > 0) {
    $sql_thu .= " AND MONTH(pg.NgayGiao) = :thang";
    $params_thu[':thang'] = $thang;
}

if ($nam > 0) {
    $sql_thu .= " AND YEAR(pg.NgayGiao) = :nam";
    $params_thu[':nam'] = $nam;
}

if ($mahang) {
    $sql_thu .= " AND h.MaHang = :mahang";
    $params_thu[':mahang'] = $mahang;
}

$sql_thu .= " GROUP BY h.MaHang, k.MaKho, MONTH(pg.NgayGiao), YEAR(pg.NgayGiao)
              ORDER BY Nam DESC, Thang DESC, TongDoanhThu DESC";

$stmt_thu = $pdo->prepare($sql_thu);
$stmt_thu->execute($params_thu);
$results_thu = $stmt_thu->fetchAll(PDO::FETCH_ASSOC);

// Tính tổng chi và thu
$tong_chi = array_sum(array_column($results_chi, 'TongChiPhi'));
$tong_thu = array_sum(array_column($results_thu, 'TongDoanhThu'));
$loi_nhuan = $tong_thu - $tong_chi;

// Dữ liệu cho biểu đồ - So sánh Thu/Chi theo tháng
$chart_months = [];
$chart_thu = [];
$chart_chi = [];

// Tạo mảng tháng từ dữ liệu
$months_data = [];

foreach ($results_thu as $row) {
    $key = $row['Nam'] . '-' . str_pad($row['Thang'], 2, '0', STR_PAD_LEFT);
    if (!isset($months_data[$key])) {
        $months_data[$key] = ['thu' => 0, 'chi' => 0];
    }
    $months_data[$key]['thu'] += $row['TongDoanhThu'];
}

foreach ($results_chi as $row) {
    $key = $row['Nam'] . '-' . str_pad($row['Thang'], 2, '0', STR_PAD_LEFT);
    if (!isset($months_data[$key])) {
        $months_data[$key] = ['thu' => 0, 'chi' => 0];
    }
    $months_data[$key]['chi'] += $row['TongChiPhi'];
}

ksort($months_data);

foreach ($months_data as $key => $data) {
    $chart_months[] = 'Tháng ' . $key;
    $chart_thu[] = $data['thu'];
    $chart_chi[] = $data['chi'];
}

$chart_labels = json_encode($chart_months);
$chart_data_thu = json_encode($chart_thu);
$chart_data_chi = json_encode($chart_chi);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống Kê Thu Chi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #7c3aed;
            --success-color: #22c55e;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --dark-color: #1e293b;
            --light-bg: #f8fafc;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: var(--light-bg);
            min-height: calc(100vh - 76px);
            margin-top: 76px;
            padding: 30px 0;
        }

        .navbar {
            background: linear-gradient(135deg, #4a69bd, #6a11cb, #2575fc) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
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

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .page-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
        }

        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .stats-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .stats-card.chi .icon {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .stats-card.thu .icon {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }

        .stats-card.profit .icon {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .stats-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .stats-card .label {
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .filter-card label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #e2e8f0;
        }

        .section-header h3 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--dark-color);
        }

        .section-header i {
            font-size: 1.8rem;
            margin-right: 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .custom-table {
            margin: 0;
            border: none;
        }

        .custom-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .custom-table thead th {
            border: none;
            padding: 16px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .custom-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        .custom-table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .custom-table tbody td {
            padding: 16px;
            vertical-align: middle;
            color: #475569;
            border: none;
        }

        .chart-container {
            position: relative;
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-top: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .text-success-custom {
            color: var(--success-color) !important;
            font-weight: 600;
        }

        .text-danger-custom {
            color: var(--danger-color) !important;
            font-weight: 600;
        }

        .text-info-custom {
            color: var(--info-color) !important;
            font-weight: 600;
        }

        .stats-badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-block;
            margin-left: 10px;
        }

        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 1.5rem;
            }
            
            .stats-card .value {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
                📦 <span class="ms-2">Hệ Thống Quản Lý Kho</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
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

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Nghiệp vụ
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="donmua.php">🛒 Đơn mua</a></li>
                            <li><a class="dropdown-item" href="dondat.php">📑 Đơn đặt</a></li>
                            <li><a class="dropdown-item" href="phieunhap.php">📥 Phiếu nhập</a></li>
                            <li><a class="dropdown-item" href="phieugiao.php">📤 Phiếu giao</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown">
                            Tài chính
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="thongketonkho.php">📝 Thống kê tồn kho</a></li>
                            <li><a class="dropdown-item active" href="thongkethuchi.php">🏦 Thống kê thu chi</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <h2><i class="fas fa-chart-line me-3"></i>Thống Kê Thu Chi</h2>
            </div>

            <!-- Thống kê tổng quan -->
            <div class="row">
                <div class="col-md-4">
                    <div class="stats-card chi">
                        <div class="icon">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <div class="label">Tổng Chi Phí</div>
                        <div class="value text-danger-custom"><?php echo number_format($tong_chi, 0, ',', '.'); ?>đ</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card thu">
                        <div class="icon">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                        <div class="label">Tổng Doanh Thu</div>
                        <div class="value text-success-custom"><?php echo number_format($tong_thu, 0, ',', '.'); ?>đ</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card profit">
                        <div class="icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="label">Lợi Nhuận</div>
                        <div class="value <?php echo $loi_nhuan >= 0 ? 'text-success-custom' : 'text-danger-custom'; ?>">
                            <?php echo number_format($loi_nhuan, 0, ',', '.'); ?>đ
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bộ lọc -->
            <div class="filter-card">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label><i class="fas fa-warehouse me-2"></i>Chọn Kho</label>
                            <select name="makho" class="form-select">
                                <option value="">Tất cả kho</option>
                                <?php foreach ($khos as $kho): ?>
                                    <option value="<?php echo htmlspecialchars($kho['MaKho']); ?>" 
                                        <?php echo $makho === $kho['MaKho'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kho['TenKho']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label><i class="fas fa-box me-2"></i>Chọn Hàng Hóa</label>
                            <select name="mahang" class="form-select">
                                <option value="">Tất cả hàng hóa</option>
                                <?php foreach ($hangs as $hang): ?>
                                    <option value="<?php echo htmlspecialchars($hang['MaHang']); ?>" 
                                        <?php echo $mahang === $hang['MaHang'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($hang['MaHang'] . ' - ' . $hang['TenH']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label><i class="fas fa-calendar me-2"></i>Tháng</label>
                            <select name="thang" class="form-select">
                                <option value="0">Tất cả tháng</option>
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $thang === $i ? 'selected' : ''; ?>>
                                        Tháng <?php echo $i; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label><i class="fas fa-calendar-alt me-2"></i>Năm</label>
                            <select name="nam" class="form-select">
                                <?php 
                                $currentYear = date('Y');
                                for ($y = $currentYear; $y >= $currentYear - 5; $y--): 
                                ?>
                                    <option value="<?php echo $y; ?>" <?php echo $nam === $y ? 'selected' : ''; ?>>
                                        <?php echo $y; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>Lọc
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Chi tiết Chi phí -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-money-bill-wave"></i>
                    <h3>Chi Tiết Chi Phí <span class="stats-badge"><?php echo count($results_chi); ?> bản ghi</span></h3>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Mã Hàng</th>
                                <th>Tên Hàng</th>
                                <th>Kho</th>
                                <th>Thời Gian</th>
                                <th>SL Nhập</th>
                                <th>Giá Nhập TB</th>
                                <th>Tổng Chi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results_chi)): ?>
                                <tr><td colspan="7" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Không có dữ liệu chi phí</p>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($results_chi as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['MaHang']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['TenH']); ?></td>
                                        <td><i class="fas fa-warehouse me-1"></i><?php echo htmlspecialchars($row['TenKho']); ?></td>
                                        <td><?php echo str_pad($row['Thang'], 2, '0', STR_PAD_LEFT) . '/' . $row['Nam']; ?></td>
                                        <td><?php echo number_format($row['TongSLNhap']); ?></td>
                                        <td class="text-info-custom"><?php echo number_format($row['GiaNhapTB'], 0, ',', '.'); ?>đ</td>
                                        <td><strong class="text-danger-custom"><?php echo number_format($row['TongChiPhi'], 0, ',', '.'); ?>đ</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: bold;">
                                    <td colspan="6" class="text-end">TỔNG CỘNG:</td>
                                    <td><strong class="text-danger-custom"><?php echo number_format($tong_chi, 0, ',', '.'); ?>đ</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Chi tiết Doanh thu -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h3>Chi Tiết Doanh Thu <span class="stats-badge"><?php echo count($results_thu); ?> bản ghi</span></h3>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Mã Hàng</th>
                                <th>Tên Hàng</th>
                                <th>Kho</th>
                                <th>Thời Gian</th>
                                <th>SL Bán</th>
                                <th>Giá Bán TB</th>
                                <th>Tổng Thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results_thu)): ?>
                                <tr><td colspan="7" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Không có dữ liệu doanh thu</p>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($results_thu as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['MaHang']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['TenH']); ?></td>
                                        <td><i class="fas fa-warehouse me-1"></i><?php echo htmlspecialchars($row['TenKho']); ?></td>
                                        <td><?php echo str_pad($row['Thang'], 2, '0', STR_PAD_LEFT) . '/' . $row['Nam']; ?></td>
                                        <td><?php echo number_format($row['TongSLGiao']); ?></td>
                                        <td class="text-info-custom"><?php echo number_format($row['GiaGiaoTB'], 0, ',', '.'); ?>đ</td>
                                        <td><strong class="text-success-custom"><?php echo number_format($row['TongDoanhThu'], 0, ',', '.'); ?>đ</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: bold;">
                                    <td colspan="6" class="text-end">TỔNG CỘNG:</td>
                                    <td><strong class="text-success-custom"><?php echo number_format($tong_thu, 0, ',', '.'); ?>đ</strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Biểu đồ so sánh Thu Chi -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Biểu Đồ So Sánh Thu Chi Theo Tháng</h3>
                </div>
                <div class="chart-container">
                    <canvas id="chartThuChi"></canvas>
                </div>
            </div>

            <!-- Biểu đồ tròn lợi nhuận -->
            <div class="row">
                <div class="col-md-6">
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-chart-pie"></i>
                            <h3>Tỷ Lệ Thu Chi</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="chartPie"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-chart-line"></i>
                            <h3>Lợi Nhuận Theo Tháng</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="chartProfit"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bảng so sánh thu chi chi tiết -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-balance-scale"></i>
                    <h3>Bảng So Sánh Thu Chi Chi Tiết</h3>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Tháng/Năm</th>
                                <th>Tổng Chi</th>
                                <th>Tổng Thu</th>
                                <th>Lợi Nhuận</th>
                                <th>Tỷ Suất LN (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($months_data)): ?>
                                <tr><td colspan="5" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Không có dữ liệu so sánh</p>
                                </td></tr>
                            <?php else: ?>
                                <?php 
                                $total_chi_detail = 0;
                                $total_thu_detail = 0;
                                foreach ($months_data as $key => $data): 
                                    $profit = $data['thu'] - $data['chi'];
                                    $profit_rate = $data['chi'] > 0 ? ($profit / $data['chi']) * 100 : 0;
                                    $total_chi_detail += $data['chi'];
                                    $total_thu_detail += $data['thu'];
                                ?>
                                    <tr>
                                        <td><strong>Tháng <?php echo $key; ?></strong></td>
                                        <td class="text-danger-custom"><?php echo number_format($data['chi'], 0, ',', '.'); ?>đ</td>
                                        <td class="text-success-custom"><?php echo number_format($data['thu'], 0, ',', '.'); ?>đ</td>
                                        <td class="<?php echo $profit >= 0 ? 'text-success-custom' : 'text-danger-custom'; ?>">
                                            <?php echo number_format($profit, 0, ',', '.'); ?>đ
                                        </td>
                                        <td class="<?php echo $profit_rate >= 0 ? 'text-success-custom' : 'text-danger-custom'; ?>">
                                            <?php echo number_format($profit_rate, 2); ?>%
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: bold;">
                                    <td>TỔNG CỘNG</td>
                                    <td class="text-danger-custom"><?php echo number_format($total_chi_detail, 0, ',', '.'); ?>đ</td>
                                    <td class="text-success-custom"><?php echo number_format($total_thu_detail, 0, ',', '.'); ?>đ</td>
                                    <td class="<?php echo ($total_thu_detail - $total_chi_detail) >= 0 ? 'text-success-custom' : 'text-danger-custom'; ?>">
                                        <?php echo number_format($total_thu_detail - $total_chi_detail, 0, ',', '.'); ?>đ
                                    </td>
                                    <td class="<?php echo (($total_thu_detail - $total_chi_detail) / $total_chi_detail * 100) >= 0 ? 'text-success-custom' : 'text-danger-custom'; ?>">
                                        <?php echo number_format($total_chi_detail > 0 ? (($total_thu_detail - $total_chi_detail) / $total_chi_detail * 100) : 0, 2); ?>%
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Biểu đồ so sánh Thu Chi
        var ctx1 = document.getElementById('chartThuChi').getContext('2d');
        var chartThuChi = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?php echo $chart_labels; ?>,
                datasets: [{
                    label: 'Doanh Thu',
                    data: <?php echo $chart_data_thu; ?>,
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }, {
                    label: 'Chi Phí',
                    data: <?php echo $chart_data_chi; ?>,
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderColor: 'rgba(239, 68, 68, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 2,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 14,
                                weight: '600'
                            },
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('vi-VN', { 
                                    style: 'currency', 
                                    currency: 'VND' 
                                }).format(context.parsed.y);
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN', {
                                    notation: 'compact',
                                    compactDisplay: 'short'
                                }).format(value) + 'đ';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });

        // Biểu đồ tròn
        var ctx2 = document.getElementById('chartPie').getContext('2d');
        var chartPie = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Doanh Thu', 'Chi Phí'],
                datasets: [{
                    data: [<?php echo $tong_thu; ?>, <?php echo $tong_chi; ?>],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 1.5,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14,
                                weight: '600'
                            },
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('vi-VN', { 
                                    style: 'currency', 
                                    currency: 'VND' 
                                }).format(context.parsed);
                                
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = ((context.parsed / total) * 100).toFixed(2);
                                label += ' (' + percentage + '%)';
                                return label;
                            }
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });

        // Biểu đồ lợi nhuận
        var ctx3 = document.getElementById('chartProfit').getContext('2d');
        var profitData = <?php echo $chart_labels; ?>.map((label, index) => {
            return <?php echo json_encode($chart_thu); ?>[index] - <?php echo json_encode($chart_chi); ?>[index];
        });

        var chartProfit = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: <?php echo $chart_labels; ?>,
                datasets: [{
                    label: 'Lợi Nhuận',
                    data: profitData,
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 1.5,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 14,
                                weight: '600'
                            },
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('vi-VN', { 
                                    style: 'currency', 
                                    currency: 'VND' 
                                }).format(context.parsed.y);
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN', {
                                    notation: 'compact',
                                    compactDisplay: 'short'
                                }).format(value) + 'đ';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });
    </script>
</body>
</html>
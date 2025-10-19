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
$tenhang = isset($_GET['tenhang']) ? $_GET['tenhang'] : '';
$nguong = isset($_GET['nguong']) ? (int)$_GET['nguong'] : 50;

// Lấy danh sách kho cho dropdown
$stmt_kho = $pdo->query("SELECT MaKho, TenKho FROM kho");
$khos = $stmt_kho->fetchAll(PDO::FETCH_ASSOC);

// Query cho hàng nhập (dongnhap)
$sql_nhap = "
    SELECT 
        h.MaHang, 
        h.TenH, 
        h.MoTa, 
        h.DVT, 
        k.MaKho,
        k.TenKho,
        COALESCE(SUM(dn.SLNhap), 0) AS TongNhap
    FROM hang h
    CROSS JOIN kho k
    LEFT JOIN dongnhap dn ON h.MaHang = dn.MaHang 
        AND k.MaKho = (SELECT MaKho FROM phieunhap WHERE SoPN = dn.SoPN)
    WHERE 1=1
";

$conditions_nhap = [];
$params_nhap = [];

if ($makho) {
    $conditions_nhap[] = "k.MaKho = :makho";
    $params_nhap[':makho'] = $makho;
}

if ($tenhang) {
    $conditions_nhap[] = "h.TenH LIKE :tenhang";
    $params_nhap[':tenhang'] = "%$tenhang%";
}

if (!empty($conditions_nhap)) {
    $sql_nhap .= " AND " . implode(" AND ", $conditions_nhap);
}

$sql_nhap .= " GROUP BY h.MaHang, h.TenH, h.MoTa, h.DVT, k.MaKho, k.TenKho";
$sql_nhap .= " HAVING TongNhap > 0";
$sql_nhap .= " ORDER BY TongNhap DESC";

$stmt_nhap = $pdo->prepare($sql_nhap);
$stmt_nhap->execute($params_nhap);
$results_nhap = $stmt_nhap->fetchAll(PDO::FETCH_ASSOC);

// Query cho hàng bán (donggiao)
$sql_giao = "
    SELECT 
        h.MaHang, 
        h.TenH, 
        h.MoTa, 
        h.DVT, 
        k.MaKho,
        k.TenKho,
        COALESCE(SUM(dg.SLGiao), 0) AS TongGiao
    FROM hang h
    CROSS JOIN kho k
    LEFT JOIN donggiao dg ON h.MaHang = dg.MaHang 
        AND k.MaKho = (SELECT MaKho FROM phieugiao WHERE SoPG = dg.SoPG)
    WHERE 1=1
";

$conditions_giao = [];
$params_giao = [];

if ($makho) {
    $conditions_giao[] = "k.MaKho = :makho";
    $params_giao[':makho'] = $makho;
}

if ($tenhang) {
    $conditions_giao[] = "h.TenH LIKE :tenhang";
    $params_giao[':tenhang'] = "%$tenhang%";
}

if (!empty($conditions_giao)) {
    $sql_giao .= " AND " . implode(" AND ", $conditions_giao);
}

$sql_giao .= " GROUP BY h.MaHang, h.TenH, h.MoTa, h.DVT, k.MaKho, k.TenKho";
$sql_giao .= " HAVING TongGiao > 0";
$sql_giao .= " ORDER BY TongGiao DESC";

$stmt_giao = $pdo->prepare($sql_giao);
$stmt_giao->execute($params_giao);
$results_giao = $stmt_giao->fetchAll(PDO::FETCH_ASSOC);

// Query cho hàng tồn kho
$sql_ton = "
    SELECT 
        h.MaHang, 
        h.TenH, 
        h.MoTa, 
        h.DVT, 
        k.MaKho,
        k.TenKho,
        COALESCE(SUM(dn.SLNhap), 0) - COALESCE(SUM(dg.SLGiao), 0) AS TongTonKho,
        CASE 
            WHEN COALESCE(SUM(dn.SLNhap), 0) - COALESCE(SUM(dg.SLGiao), 0) < :nguong 
            THEN 'Thấp' 
            ELSE 'Bình thường' 
        END AS TrangThai
    FROM hang h
    CROSS JOIN kho k
    LEFT JOIN dongnhap dn ON h.MaHang = dn.MaHang 
        AND k.MaKho = (SELECT MaKho FROM phieunhap WHERE SoPN = dn.SoPN)
    LEFT JOIN donggiao dg ON h.MaHang = dg.MaHang 
        AND k.MaKho = (SELECT MaKho FROM phieugiao WHERE SoPG = dg.SoPG)
    WHERE 1=1
";

$conditions_ton = [];
$params_ton = [':nguong' => $nguong];

if ($makho) {
    $conditions_ton[] = "k.MaKho = :makho";
    $params_ton[':makho'] = $makho;
}

if ($tenhang) {
    $conditions_ton[] = "h.TenH LIKE :tenhang";
    $params_ton[':tenhang'] = "%$tenhang%";
}

if (!empty($conditions_ton)) {
    $sql_ton .= " AND " . implode(" AND ", $conditions_ton);
}

$sql_ton .= " GROUP BY h.MaHang, h.TenH, h.MoTa, h.DVT, k.MaKho, k.TenKho";
$sql_ton .= " HAVING TongTonKho > 0 OR :nguong = 0";
$sql_ton .= " ORDER BY TongTonKho DESC";

$stmt_ton = $pdo->prepare($sql_ton);
$stmt_ton->execute($params_ton);
$results_ton = $stmt_ton->fetchAll(PDO::FETCH_ASSOC);

// Dữ liệu cho biểu đồ (tồn kho)
$labels = [];
$data = [];
$colors = [];
foreach ($results_ton as $row) {
    $labels[] = $row['MaHang'] . ' - ' . substr($row['TenH'], 0, 20) . ' (' . $row['MaKho'] . ')';
    $data[] = (int)$row['TongTonKho'];
    // Màu đỏ nếu thấp, xanh nếu bình thường
    $colors[] = $row['TrangThai'] === 'Thấp' ? 'rgba(239, 68, 68, 0.8)' : 'rgba(34, 197, 94, 0.8)';
}
$chart_labels = json_encode($labels);
$chart_data = json_encode($data);
$chart_colors = json_encode($colors);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module Thống Kê Tồn Kho</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #7c3aed;
            --success-color: #22c55e;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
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

        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            border: none;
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
            border: none;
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

        .badge-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge-low {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        .badge-normal {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3);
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

        .empty-state p {
            font-size: 1.1rem;
            margin: 0;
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
            
            .section-header h3 {
                font-size: 1.2rem;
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
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Tài chính
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="thongketonkho.php">📝 Thống kê tồn kho</a></li>
                            <li><a class="dropdown-item" href="thongkethuchi.php">🏦 Thống kê thu chi</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h2><i class="fas fa-chart-bar me-3"></i>Thống Kê Hàng Hóa</h2>
            </div>
            
            <!-- Bộ lọc -->
            <div class="filter-card">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label><i class="fas fa-warehouse me-2"></i>Chọn Kho</label>
                            <select name="makho" class="form-select">
                                <option value="">Tất cả kho</option>
                                <?php foreach ($khos as $kho): ?>
                                    <option value="<?php echo htmlspecialchars($kho['MaKho']); ?>" <?php echo $makho === $kho['MaKho'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kho['TenKho']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label><i class="fas fa-search me-2"></i>Tìm Hàng</label>
                            <input type="text" name="tenhang" class="form-control" value="<?php echo htmlspecialchars($tenhang); ?>" placeholder="Tên hàng hoặc mã">
                        </div>
                        <div class="col-md-4">
                            <label><i class="fas fa-exclamation-triangle me-2"></i>Ngưỡng Tồn Thấp</label>
                            <input type="number" name="nguong" class="form-control" value="<?php echo $nguong; ?>" placeholder="Ví dụ: 50">
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Lọc Dữ Liệu
                        </button>
                    </div>
                </form>
            </div>

            <!-- Hàng nhập -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-arrow-down"></i>
                    <h3>Hàng Nhập <span class="stats-badge"><?php echo count($results_nhap); ?> mục</span></h3>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Mã Hàng</th>
                                <th>Tên Hàng</th>
                                <th>Mô Tả</th>
                                <th>ĐVT</th>
                                <th>Kho</th>
                                <th>Tổng Nhập</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results_nhap)): ?>
                                <tr><td colspan="6" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Không có dữ liệu hàng nhập</p>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($results_nhap as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['MaHang']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['TenH']); ?></td>
                                        <td><?php echo htmlspecialchars($row['MoTa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['DVT']); ?></td>
                                        <td><i class="fas fa-warehouse me-1"></i><?php echo htmlspecialchars($row['TenKho'] . ' (' . $row['MaKho'] . ')'); ?></td>
                                        <td><strong class="text-success"><?php echo number_format((int)$row['TongNhap']); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Hàng bán -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-arrow-up"></i>
                    <h3>Hàng Bán <span class="stats-badge"><?php echo count($results_giao); ?> mục</span></h3>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Mã Hàng</th>
                                <th>Tên Hàng</th>
                                <th>Mô Tả</th>
                                <th>ĐVT</th>
                                <th>Kho</th>
                                <th>Tổng Bán</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results_giao)): ?>
                                <tr><td colspan="6" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Không có dữ liệu hàng bán</p>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($results_giao as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['MaHang']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['TenH']); ?></td>
                                        <td><?php echo htmlspecialchars($row['MoTa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['DVT']); ?></td>
                                        <td><i class="fas fa-warehouse me-1"></i><?php echo htmlspecialchars($row['TenKho'] . ' (' . $row['MaKho'] . ')'); ?></td>
                                        <td><strong class="text-primary"><?php echo number_format((int)$row['TongGiao']); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Hàng tồn kho -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-boxes"></i>
                    <h3>Hàng Tồn Kho <span class="stats-badge"><?php echo count($results_ton); ?> mục</span></h3>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Mã Hàng</th>
                                <th>Tên Hàng</th>
                                <th>Mô Tả</th>
                                <th>ĐVT</th>
                                <th>Kho</th>
                                <th>Số Lượng Tồn</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($results_ton)): ?>
                                <tr><td colspan="7" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Không có dữ liệu tồn kho</p>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($results_ton as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['MaHang']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['TenH']); ?></td>
                                        <td><?php echo htmlspecialchars($row['MoTa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['DVT']); ?></td>
                                        <td><i class="fas fa-warehouse me-1"></i><?php echo htmlspecialchars($row['TenKho'] . ' (' . $row['MaKho'] . ')'); ?></td>
                                        <td><strong><?php echo number_format((int)$row['TongTonKho']); ?></strong></td>
                                        <td>
                                            <span class="badge-status <?php echo $row['TrangThai'] === 'Thấp' ? 'badge-low' : 'badge-normal'; ?>">
                                                <i class="fas <?php echo $row['TrangThai'] === 'Thấp' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?> me-1"></i>
                                                <?php echo htmlspecialchars($row['TrangThai']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Biểu đồ -->
            <div class="section-card">
                <div class="section-header">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Biểu Đồ Tồn Kho</h3>
                </div>
                <div class="chart-container">
                    <canvas id="chartTonKho"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Biểu đồ tồn kho
        var ctx = document.getElementById('chartTonKho').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $chart_labels; ?>,
                datasets: [{
                    label: 'Số Lượng Tồn Kho',
                    data: <?php echo $chart_data; ?>,
                    backgroundColor: <?php echo $chart_colors; ?>,
                    borderColor: <?php echo $chart_colors; ?>,
                    borderWidth: 2,
                    borderRadius: 8,
                    barThickness: 40,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 2,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 14,
                                weight: '600',
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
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
                        borderColor: 'rgba(255, 255, 255, 0.2)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('vi-VN').format(context.parsed.y);
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            color: '#64748b',
                            padding: 10,
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN').format(value);
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                size: 11,
                                weight: '500'
                            },
                            color: '#64748b',
                            padding: 10,
                            maxRotation: 45,
                            minRotation: 45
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
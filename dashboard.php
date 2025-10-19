<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Hệ Thống Quản Lý Kho</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: linear-gradient(135deg, #667eea, #764ba2);
    }
    .navbar-brand, .nav-link, .dropdown-toggle {
      color: #fff !important;
      font-weight: 500;
    }
    .nav-link:hover, .dropdown-item:hover {
      background-color: rgba(255,255,255,0.1);
      border-radius: 6px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: 0.2s;
    }
    .card:hover {
      transform: translateY(-4px);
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
                        <a class="nav-link dropdown-toggle <?= basename($_SERVER['PHP_SELF'])=='nhacungcap.php'?'active':'' ?>"
                            href="#" role="button" data-bs-toggle="dropdown">
                            Quản lý
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item <?= basename($_SERVER['PHP_SELF'])=='nhacungcap.php'?'active':'' ?>"
                                    href="nhacungcap.php">🏭 Nhà cung cấp</a></li>
                            <li><a class="dropdown-item" href="khachhang.php">👥 Khách hàng</a></li>
                            <li><a class="dropdown-item" href="hang.php">📦 Hàng hóa</a></li>
                            <li><a class="dropdown-item" href="kho.php">🏢 Kho</a></li>
                        </ul>
                    </li>

                    <!-- Nghiệp vụ -->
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

                    <!-- Tài chính -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Tài chính
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="thongketonkho.php">📝 Thống kê tồn kho</a></li>
                            <li><a class="dropdown-item" href="thongkethuchi">🏦 Thống kê thu chi</a></li>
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

<!-- Nội dung Dashboard -->
<div class="container mt-4">
  <h1 class="mb-4">📊 Dashboard</h1>

  <div class="row g-4">
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Nhà cung cấp</h4>
        <p>Quản lý NCC</p>
        <a href="nhacungcap.php" class="btn btn-primary btn-sm">Xem</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Khách hàng</h4>
        <p>Danh sách KH</p>
        <a href="khachhang.php" class="btn btn-primary btn-sm">Xem</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Hàng hóa</h4>
        <p>Tồn kho, mặt hàng</p>
        <a href="hang.php" class="btn btn-primary btn-sm">Xem</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Kho</h4>
        <p>Quản lý kho</p>
        <a href="kho.php" class="btn btn-primary btn-sm">Xem</a>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-2">
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Đơn mua</h4>
        <a href="donmua.php" class="btn btn-success btn-sm">Quản lý</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Đơn đặt</h4>
        <a href="dondat.php" class="btn btn-success btn-sm">Quản lý</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Phiếu nhập</h4>
        <a href="phieunhap.php" class="btn btn-success btn-sm">Quản lý</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Phiếu giao</h4>
        <a href="phieugiao.php" class="btn btn-success btn-sm">Quản lý</a>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-2">
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Phiếu chi</h4>
        <a href="phieuchi.php" class="btn btn-danger btn-sm">Quản lý</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Phiếu thu</h4>
        <a href="phieuthu.php" class="btn btn-danger btn-sm">Quản lý</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Thống kê tồn kho</h4>
        <a href="phieuthu.php" class="btn btn-danger btn-sm">Quản lý</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h4>Thống kê thu chi</h4>
        <a href="phieuthu.php" class="btn btn-danger btn-sm">Quản lý</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quên mật khẩu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-gradient" style="background: linear-gradient(135deg,#667eea,#764ba2);">

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4" style="width: 400px; border-radius:15px;">
    <h3 class="text-center text-danger mb-3">Quên mật khẩu</h3>
    <form action="#" method="POST">
      <div class="mb-3">
        <label class="form-label">Nhập Email đã đăng ký</label>
        <input type="email" name="email" class="form-control" placeholder="abc@example.com" required>
      </div>
      <button type="submit" class="btn btn-danger w-100">Gửi link đặt lại</button>
    </form>
    <div class="mt-3 text-center">
      <a href="login.php" class="text-decoration-none">← Quay lại đăng nhập</a>
    </div>
  </div>
</div>

</body>
</html>

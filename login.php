<?php
// Initialize the session
session_start();
 
// Check if the user is already logged in, if yes then redirect him to dashboard page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: dashboard.php");
    exit;
}
 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = $login_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $username_err = "Vui lòng nhập username!";
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $password_err = "Vui lòng nhập mật khẩu!";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            
            // Set parameters
            $param_username = $username;
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Store result
                mysqli_stmt_store_result($stmt);
                
                // Check if username exists, if yes then verify password
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    // Bind result variables
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            
                            // Redirect user to dashboard page
                            header("location: dashboard.php");
                        } else{
                            // Password is not valid, display a generic error message
                            $login_err = "Bạn đã nhập sai username hoặc mật khẩu. Vui lòng nhập lại!";
                        }
                    }
                } else{
                    // Username doesn't exist, display a generic error message
                    $login_err = "Bạn đã nhập sai username hoặc mật khẩu. Vui lòng nhập lại!";
                }
            } else{
                echo "Đã sảy ra lỗi, vui lòng thử lại sau.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
    
    // Close connection
    mysqli_close($link);
}
?>
 
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập - Hệ Thống Quản Lý Kho Hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
    }
    .wrapper {
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      width: 560px; /* to hơn */
      animation: fadeIn 0.8s ease;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .text-header h3 {
      font-weight: 700;
      color: #333;
      margin-bottom: 20px;
      font-size: 26px;
    }
    .avatar {
      width: 100px;
      border-radius: 50%;
      margin: 15px auto;
      display: block;
      border: 3px solid #667eea;
    }
    .form-control, .form-select {
      border-radius: 12px;
      padding: 14px 16px;
      font-size: 16px;
      margin-bottom: 15px;
    }
    .form-control:focus, .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.25rem rgba(102,126,234,.25);
    }
    .btn-login {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
      border-radius: 12px;
      padding: 12px 26px;
      font-size: 16px;
      width: 100%;
      color: #fff;
      transition: 0.3s;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #5a67d8, #6b46c1);
      transform: translateY(-2px);
    }
    .extra-link {
      text-align: right;
      font-size: 14px;
      margin-bottom: 10px;
    }
    .extra-link a {
      text-decoration: none;
      color: #667eea;
      font-weight: 500;
    }
    .extra-link a:hover {
      text-decoration: underline;
    }
    .register-link {
      margin-top: 15px;
      font-size: 15px;
      text-align: center;
    }
    .register-link a {
      color: #667eea;
      font-weight: 600;
      text-decoration: none;
    }
    .register-link a:hover {
      text-decoration: underline;
    }
    .header-title {
      position: absolute;
      top: 20px;
      text-align: center;
      width: 100%;
      font-size: 24px;
      font-weight: bold;
      color: #fff;
      letter-spacing: 1px;
    }
  </style>
</head>
<body>
  <div class="header-title">HỆ THỐNG QUẢN LÝ KHO HÀNG</div>

  <div class="wrapper">
    <div class="text-header text-center">
      <h3>Đăng nhập vào hệ thống</h3>
    </div>
    <img src="https://www.w3schools.com/howto/img_avatar2.png" alt="img login" class="avatar">

    <?php 
      if(!empty($login_err)){
          echo '<div class="alert alert-danger">' . $login_err . '</div>';
      }        
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    
      <input type="text" name="username" placeholder="Nhập username" 
        class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" 
        value="<?php echo $username; ?>">
      <span class="invalid-feedback"><?php echo $username_err; ?></span> 

      <input type="password" name="password" placeholder="Nhập mật khẩu" 
        class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
      <span class="invalid-feedback"><?php echo $password_err; ?></span>

      <div class="extra-link">
        <a href="forgot_password.php">Quên mật khẩu?</a>
      </div>

      <button type="submit" class="btn-login">Đăng nhập</button>

      <div class="register-link">
        Không có tài khoản? <a href="register.php">Đăng ký ngay!</a>
      </div>
    </form>
  </div>
</body>
</html>

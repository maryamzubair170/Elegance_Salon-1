<?php
include("protected_route.php");

if (isset($_POST['LOGIN'])) {
    extract($_POST);

    $select_query = "SELECT * FROM users WHERE user_email = '$user_email' AND user_password = sha1('$user_password')";
    $execute = mysqli_query($conn, $select_query);
    $count_users = mysqli_num_rows($execute);

    if ($count_users > 0) {
        $getData = mysqli_fetch_array($execute);

        $_SESSION['fname'] = $getData['user_firstname'];
        $_SESSION['lname'] = $getData['user_lastname'];
        $_SESSION['email'] = $getData['user_email'];
        $_SESSION['role'] = $getData['user_role'];
        $_SESSION['user_id'] = $getData['user_id'];
        $_SESSION['stylist_id'] = 0;
        $_SESSION['stylist_name'] = '';

        $role = strtolower($getData['user_role']);

        if ($role == 'stylist') {
            $uid = (int)$getData['user_id'];
            $stRes = mysqli_query($conn, "SELECT stylist_id, stylist_name FROM stylists WHERE user_id = $uid LIMIT 1");
            if ($stRes && mysqli_num_rows($stRes) > 0) {
                $stData = mysqli_fetch_array($stRes);
                $_SESSION['stylist_id'] = (int)$stData['stylist_id'];
                $_SESSION['stylist_name'] = $stData['stylist_name'];
            }

            die;

            echo "<script>
                alert('Login Successful!');
                location.assign('my_appointments.php');
            </script>";
        } elseif ($role == 'admin') {
            echo "<script>
                alert('Login Successful!');
                location.assign('my_appointments.php');
            </script>";
        } else {
            echo "<script>
                alert('Login Successful!');
            location.assign('admin_dashboard.php');
            </script>";
        }
    } else {
        echo "<script>
            alert('Incorrect Credentials!');
            location.assign('login.php');
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Screen - Spark Admin Premium Bootstrap 5 Admin Dashboard Template</title>
  <meta name="description" content="Login Screen - Spark Admin Premium Bootstrap 5 Admin Dashboard Template">
  <meta name="author" content="Salon Management Admin Team">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/images/favicon.ico">

  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="assets/libs/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/libs/bootstrap-icons/bootstrap-icons.css">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
  <!-- START: Authentication Container & Login Card -->
  <div class="login-wrapper">
    <!-- Glowing background shapes for modern visual appearance -->
    <div class="login-bg-shape login-bg-shape-1"></div>
    <div class="login-bg-shape login-bg-shape-2"></div>

    <!-- Main centered Login card -->
    <div class="login-card">
      <!-- Brand Identity -->
      <a href="index.html" class="login-brand text-decoration-none">
        <i class="bi bi-asterisk"></i>
        <span>Elegance Salon</span>
      </a>
      <p class="login-subtitle">Please sign in to access your dashboard</p>

      <!-- Login Form -->
      <form method="POST" id="loginForm" class="needs-validation" novalidate>
        <!-- Email Input Group -->
        <div class="login-form-group">
          <label for="email" class="login-form-label">Email Address</label>
          <div class="login-input-group">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" id="email" name="user_email" class="login-input" placeholder="name@company.com" required>
          </div>
        </div>

        <!-- Password Input Group -->
        <div class="login-form-group">
          <label for="password" class="login-form-label">Password</label>
          <div class="login-input-group">
            <i class="bi bi-shield-lock input-icon"></i>
            <input type="password" id="password" name="user_password" class="login-input login-input-password" placeholder="••••••••" required>
            <button type="button" class="password-toggle-btn" id="toggle-password" aria-label="Show password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" name="LOGIN" class="btn-login" id="btn-submit">
          <span>Sign In to Dashboard</span>
          <i class="bi bi-arrow-right"></i>
        </button>
      </form>

      <!-- Divider -->
      <div class="login-divider">Or sign in with</div>

      <!-- Social Logins -->
      <div class="social-login-grid">
        <button class="btn-social" type="button" id="btn-google">
          <i class="bi bi-google text-danger"></i>
          <span>Google</span>
        </button>
        <button class="btn-social" type="button" id="btn-github">
          <i class="bi bi-github"></i>
          <span>GitHub</span>
        </button>
      </div>

      <!-- Footer Link -->
      <p class="login-footer-text">
        Don't have an account? <a href="#" id="link-register">Register Now</a>
      </p>
    </div>
  </div>
  <!-- END: Authentication Container & Login Card -->

  <!-- Local Bootstrap bundle -->
  <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Authentication interactions script -->
  <script src="assets/js/auth.js"></script>
</body>
</html>
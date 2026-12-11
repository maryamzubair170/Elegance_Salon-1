<?php
include("portal/config/db.php");

if (isset($_POST['login'])) {
    extract($_POST);

    $sha1_password = sha1($user_password);
    $emailSafe     = mysqli_real_escape_string($conn, $user_email);

    $select_query = "SELECT * FROM users WHERE user_email = '$emailSafe' AND user_password = '$sha1_password'";
    $execute      = mysqli_query($conn, $select_query);
    $count_users  = mysqli_num_rows($execute);

    if ($count_users > 0) {
        $getData = mysqli_fetch_array($execute);

        $_SESSION['fname']  = $getData['user_firstname'];
        $_SESSION['lname']  = $getData['user_lastname'];
        $_SESSION['email']  = $getData['user_email'];
        $_SESSION['role']   = $getData['user_role'];
        $_SESSION['status'] = $getData['status'] ?? 'Active';

        $role = strtolower(trim($getData['user_role']));

        if ($role === 'admin' || $role === 'receptionist' || $role === 'stylist') {
            echo "<script>
                alert('Login Successful!');
                location.assign('portal/index.php');
            </script>";
            exit;
        } else {
            
            echo "<script>
                alert('Login Successful!');
                location.assign('index.php');
            </script>";
            exit;
        }
    } else {
        echo "<script>
            alert('Incorrect Credentials');
            location.assign('login.php');
        </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>LOGIN - ELEGANCE SALON</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row justify-content-center align-items-center" style="min-height: 85vh;">
                <div class="col-lg-5 col-md-7 col-sm-10">
                    <div class="bg-white p-4 p-sm-5 shadow-sm border">
                        <div class="text-center mb-4">
                            <p class="text-primary text-uppercase mb-1" style="letter-spacing: 3px;">
                                <a href="index.php" class="text-primary text-decoration-none">ELEGANCE SALON</a>
                            </p>
                            <h2 class="mb-0">LOGIN</h2>
                        </div>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label id="login_label" for="user_email" class="form-label">EMAIL</label>
                                <input type="text" class="form-control p-3" id="user_email" name="user_email" placeholder="Enter Admin Email" autocomplete="off" required>
                            </div>

                            <div class="mb-4">
                                <label for="user_password" class="form-label">PASSWORD</label>
                                <input type="password" class="form-control p-3" id="user_password" name="user_password" placeholder="Enter Your Password" autocomplete="off" required>
                            </div>

                            <div class="mt-3 text-center">
                                <button class="btn btn-primary w-100 py-3 text-uppercase" type="submit" name="login">LOGIN</button>
                            </div>

                            <div class="mt-3 text-center">
                                <p class="mb-0">Don't have an account? <a href="register.php" class="text-primary">REGISTER</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function changeRoleField() {
            var role = document.getElementById("user_role").value;
            var label = document.getElementById("login_label");
            var input = document.getElementById("user_email");

            if (role == "admin") {
                label.innerHTML = "ADMIN EMAIL";
                input.placeholder = "Enter Admin Email";
            } else if (role == "receptionist") {
                label.innerHTML = "RECEPTIONIST ID";
                input.placeholder = "Enter Receptionist ID";
            } else if (role == "stylist") {
                label.innerHTML = "STYLIST ID";
                input.placeholder = "Enter Stylist ID";
            } else {
                label.innerHTML = "CUSTOMER ID";
                input.placeholder = "Enter Customer ID";
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>
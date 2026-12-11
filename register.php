
<?php
include("portal/config/db.php");

if (isset($_POST['register'])) {
    $user_firstname = $_POST['user_firstname'];
    $user_lastname  = $_POST['user_lastname'];
    $user_email     = $_POST['user_email'];
    $user_password  = $_POST['user_password'];

    $check_query = mysqli_query($conn, "SELECT * FROM `users` WHERE `user_email` = '$user_email'");
    if (mysqli_num_rows($check_query) > 0) {
        echo "<script>
            alert('Email already exists!');
            location.assign('register.php');
        </script>";
        exit();
    }

    $role = "customer";
    $password = sha1($user_password);

    $insert_query = "INSERT INTO `users` (`user_firstname`, `user_lastname`, `user_email`, `user_password`, `user_role`) 
                     VALUES ('$user_firstname', '$user_lastname', '$user_email', '$password', '$role')";
    $execute = mysqli_query($conn, $insert_query);

    if ($execute) {
        echo "<script>
            alert('Registration Successful!');
            location.assign('login.php');
        </script>";
    } else {
        echo "<script>
            alert('Registration Failed!');
            location.assign('register.php');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>REGISTER - ELEGANCE SALON</title>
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

                <div class="col-lg-6 col-md-8 col-sm-10">

                    <div class="bg-white p-4 p-sm-5 shadow-sm border">

                        <div class="text-center mb-4">
                            <p class="text-primary text-uppercase mb-1" style="letter-spacing: 3px;">
                                ELEGANCE SALON
                            </p>
                            <h2 class="mb-0">CREATE AN ACCOUNT</h2>
                        </div>

                        <form method="POST" action="">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="user_firstname" class="form-label">FIRST NAME</label>
                                    <input type="text" class="form-control p-3"
                                        id="user_firstname"
                                        name="user_firstname"
                                        placeholder="Enter First Name"
                                        autocomplete="off" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="user_lastname" class="form-label">LAST NAME</label>
                                    <input type="text" class="form-control p-3"
                                        id="user_lastname"
                                        name="user_lastname"
                                        placeholder="Enter Last Name"
                                        autocomplete="off" required>
                                </div>

                                <div class="col-12">
                                    <label for="user_email" class="form-label">EMAIL ADDRESS</label>
                                    <input type="email" class="form-control p-3"
                                        id="user_email"
                                        name="user_email"
                                        placeholder="Enter Your Email"
                                        autocomplete="off" required>
                                </div>

                                <div class="col-12">
                                    <label for="user_password" class="form-label">PASSWORD</label>
                                    <input type="password" class="form-control p-3"
                                        id="user_password"
                                        name="user_password"
                                        placeholder="Enter Your Password"
                                        autocomplete="off" required>
                                </div>

                                <div class="col-12 mt-4">
                                    <button class="btn btn-primary w-100 py-3 text-uppercase"
                                        type="submit" name="register">
                                        REGISTER ACCOUNT
                                    </button>
                                </div>

                                <div class="col-12 mt-3 text-center">
                                    <p class="mb-0">
                                        Already have an account?
                                        <a href="login.php" class="text-primary">LOGIN</a>
                                    </p>
                                </div>

                            </div>

                        </form>

                        <hr class="my-4">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <a href="<?php echo $client->createAuthUrl(); ?>"
                                    class="btn btn-outline-dark w-100 py-3">
                                    <i class="fab fa-google me-2"></i>
                                    Register with Google
                                </a>
                            </div>

                            <div class="col-md-6">
                                <a href="login.php"
                                    class="btn btn-outline-dark w-100 py-3">
                                    <i class="fab fa-facebook-f me-2"></i>
                                    Register with Facebook
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="js/main.js"></script>

</body>
</html>

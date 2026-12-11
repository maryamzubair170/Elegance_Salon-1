
<?php
include("includes/header.php");


include("config/db.php");
include("protected_route.php");


$msg = "";

if (isset($_POST['save_bill'])) {
    extract($_POST);

    $client_name = $_POST['client_name'];
    $service_name = $_POST['service_name'];
    $service_amount = $_POST['service_amount'];

    $query = "INSERT INTO billings (client_name, service_name, service_amount, status)
              VALUES ('$client_name', '$service_name', '$service_amount', 'Pending')";

    if (mysqli_query($conn, $query)) {
        $msg = "Bill saved successfully.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

$billings_result = mysqli_query($conn, "SELECT * FROM billings ORDER BY client_id");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>BILLINGS AND REMINDERS - ELEGANCE SALON</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid bg-white border-bottom py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="text-primary mb-0">ELEGANCE SALON</h4>
                <small class="text-muted">BILLINGS AND REMINDERS</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="receptionist_dashboard.php" class="btn btn-outline-dark btn-sm">DASHBOARD</a>
                <a href="logout.php" class="btn btn-primary btn-sm px-3">LOGOUT</a>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="mb-4">
            <h2 class="mb-1">BILLINGS AND REMINDERS</h2>
            <p class="text-muted mb-0">Manage client bills, payments, and appointment reminders.</p>
        </div>

        <?php if ($msg != "") { ?>
            <div class="alert alert-info">
                <?php echo $msg; ?>
            </div>
        <?php } ?>

        <div class="bg-white border p-4 mb-4">
            <h4 class="mb-3">CREATE BILL / REMINDER</h4>
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">CLIENT NAME</label>
                        <input type="text" name="client_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">SERVICE</label>
                        <input type="text" name="service_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">AMOUNT</label>
                        <input type="number" name="service_amount" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" name="save_bill" class="btn btn-primary">SAVE BILL</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white border p-4">
            <h4 class="mb-3">BILLINGS AND REMINDERS</h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>CLIENT</th>
                            <th>SERVICE</th>
                            <th>AMOUNT</th>
                            <th>REMINDER / STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($billings_result && mysqli_num_rows($billings_result) > 0) {
                            $sr = 1;
                            while ($row = mysqli_fetch_assoc($billings_result)) {
                                ?>
                                <tr>
                                    <td><?php echo $sr++; ?></td>
                                    <td><?php echo $row['client_name']; ?></td>
                                    <td><?php echo $row['service_name']; ?></td>
                                    <td><?php echo $row['service_amount']; ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No bills added yet.</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>
<?php
include("includes/footer.php");
?>
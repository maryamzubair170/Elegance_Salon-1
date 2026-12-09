<?php
include("includes/header.php");

if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
} else {
    $role = '';
}

if (isset($_SESSION['fname'])) {
    $name = $_SESSION['fname'];
} elseif (isset($_SESSION['user_fname'])) {
    $name = $_SESSION['user_fname'];
} else {
    $name = 'User';
}

$today = date('Y-m-d');
?>

<main class="main-content">

<?php if ($role == 'admin') {
    $usersCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
    $servicesCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM services"));
    $inventoryCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM inventory"));
    $staffCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM staff"));
?>
    <div class="card">
        <div class="card-top">
            <h3>ADMIN DASHBOARD</h3>
        </div>
        <p style="margin-bottom:16px; color:#7a705e;">Hello, <?php echo $name; ?>. Here is a quick look at the salon.</p>

        <div class="action-btns" style="margin-bottom:20px;">
            <span class="qty-badge">USERS: <?php echo $usersCount; ?></span>
            <span class="qty-badge">SERVICES: <?php echo $servicesCount; ?></span>
            <span class="qty-badge">STAFF: <?php echo $staffCount; ?></span>
            <span class="qty-badge">INVENTORY ITEMS: <?php echo $inventoryCount; ?></span>
        </div>

        <div class="action-btns">
            <a href="services.php" class="btn-quick-action">SERVICES</a>
            <a href="all_inventory.php" class="btn-gold">INVENTORY</a>
            <a href="reports.php" class="btn-gold">REPORTS</a>
        </div>
    </div>

<?php } elseif ($role == 'receptionist') {
    $clientsCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM clients"));
    $todayAppts = mysqli_query($conn, "SELECT * FROM appointments WHERE appointment_date = '$today'");
    if ($todayAppts) {
        $todayCount = mysqli_num_rows($todayAppts);
    } else {
        $todayCount = 0;
    }
?>
    <div class="card">
        <div class="card-top">
            <h3>RECEPTIONIST DASHBOARD</h3>
        </div>
        <p style="margin-bottom:16px; color:#7a705e;">Hello, <?php echo $name; ?>. Manage today's bookings and clients.</p>

        <div class="action-btns" style="margin-bottom:20px;">
            <span class="qty-badge">TOTAL CLIENTS: <?php echo $clientsCount; ?></span>
            <span class="qty-badge">TODAY'S APPOINTMENTS: <?php echo $todayCount; ?></span>
        </div>

        <div class="action-btns">
            <a href="appointments.php" class="btn-quick-action">APPOINTMENTS</a>
            <a href="clients.php" class="btn-gold">CLIENTS</a>
            <a href="payments.php" class="btn-gold">PAYMENTS</a>
        </div>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>TODAY'S APPOINTMENTS</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CLIENT ID</th>
                        <th>SERVICE ID</th>
                        <th>TIME</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($todayAppts && mysqli_num_rows($todayAppts) > 0) {
                        while ($row = mysqli_fetch_array($todayAppts)) {
                            ?>
                            <tr>
                                <td><?php echo $row['appointment_id']; ?></td>
                                <td><?php echo $row['client_id']; ?></td>
                                <td><?php echo $row['service_id']; ?></td>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><span class="qty-badge"><?php echo $row['status']; ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:20px; color:#7a705e;">No appointments for today.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<?php } elseif ($role == 'stylist') {
    if (isset($_SESSION['stylist_id']) && $_SESSION['stylist_id'] != '') {
        $stylistId = $_SESSION['stylist_id'];
    } elseif (isset($_SESSION['user_id']) && $_SESSION['user_id'] != '') {
        $stylistId = $_SESSION['user_id'];
    } else {
        $stylistId = 0;
    }

    if ($stylistId > 0) {
        $myAppts = mysqli_query($conn, "SELECT * FROM appointments WHERE stylist_id = $stylistId ORDER BY appointment_date, appointment_time");
    } else {
        $myAppts = mysqli_query($conn, "SELECT * FROM appointments ORDER BY appointment_date, appointment_time");
    }
?>
    <div class="card">
        <div class="card-top">
            <h3>STYLIST DASHBOARD</h3>
        </div>
        <p style="margin-bottom:16px; color:#7a705e;">Hello, <?php echo $name; ?>. Here are your assigned appointments.</p>

        <div class="action-btns" style="margin-bottom:20px;">
            <a href="my_appointments.php" class="btn-quick-action">MY APPOINTMENTS</a>
            <a href="my_schedule.php" class="btn-gold">MY SCHEDULE</a>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CLIENT ID</th>
                        <th>SERVICE ID</th>
                        <th>DATE</th>
                        <th>TIME</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($myAppts && mysqli_num_rows($myAppts) > 0) {
                        while ($row = mysqli_fetch_array($myAppts)) {
                            ?>
                            <tr>
                                <td><?php echo $row['appointment_id']; ?></td>
                                <td><?php echo $row['client_id']; ?></td>
                                <td><?php echo $row['service_id']; ?></td>
                                <td><?php echo $row['appointment_date']; ?></td>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><span class="qty-badge"><?php echo $row['status']; ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding:20px; color:#7a705e;">No appointments assigned yet.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<?php } else { ?>
    <div class="card">
        <div class="card-top">
            <h3>WELCOME</h3>
        </div>
        <p style="color:#7a705e;">Please log in with a valid role to view your dashboard.</p>
    </div>
<?php } ?>

</main>

<?php
include("includes/footer.php");
?>
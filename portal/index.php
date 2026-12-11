<?php
include("includes/header.php");

if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
} else {
    $role = "";
}

if (isset($_SESSION['fname'])) {
    $name = $_SESSION['fname'];
} elseif (isset($_SESSION['user_fname'])) {
    $name = $_SESSION['user_fname'];
} else {
    $name = "User";
}

$today = date("Y-m-d");
?>

<style>
.portal-welcome-box {
    background: #ffffff;
    border: 1px solid #e6dcc8;
    border-radius: 12px;
    padding: 18px 22px;
    margin-bottom: 18px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}
.portal-welcome-box h3 {
    margin: 0 0 4px 0;
    font-size: 20px;
    font-weight: 700;
    color: #2f2416;
}
.portal-welcome-box p {
    margin: 0;
    font-size: 14px;
    color: #7a705e;
}
.portal-cards-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 18px;
}
.portal-cards-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-bottom: 18px;
}
.portal-stat-card {
    background: #ffffff;
    border: 1px solid #e6dcc8;
    border-radius: 12px;
    padding: 18px;
}
.portal-stat-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #7a705e;
    margin-bottom: 8px;
}
.portal-stat-num {
    font-size: 28px;
    font-weight: 700;
    color: #2f2416;
}
.portal-section-card {
    background: #ffffff;
    border: 1px solid #e6dcc8;
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 18px;
}
.portal-section-title {
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    color: #2f2416;
    margin: 0 0 14px 0;
    padding-bottom: 10px;
    border-bottom: 1px solid #f2ead9;
}
.portal-btn-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
@media (max-width: 992px) {
    .portal-cards-grid-4 {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 576px) {
    .portal-cards-grid-4,
    .portal-cards-grid-2 {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="main-content">
<?php if ($role == "admin") {
    $usersCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
    $servicesCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM services"));
    $inventoryCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM inventory"));
    $staffCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM staff"));
?>
    <div class="portal-welcome-box">
        <div>
            <h3>ADMIN DASHBOARD</h3>
            <p>Hello, <?php echo $name; ?>. Here is a quick look at the salon.</p>
        </div>
        <span class="qty-badge">ADMIN</span>
    </div>

    <div class="portal-cards-grid-4">
        <div class="portal-stat-card">
            <div class="portal-stat-title">USERS</div>
            <div class="portal-stat-num"><?php echo $usersCount; ?></div>
        </div>

        <div class="portal-stat-card">
            <div class="portal-stat-title">SERVICES</div>
            <div class="portal-stat-num"><?php echo $servicesCount; ?></div>
        </div>

        <div class="portal-stat-card">
            <div class="portal-stat-title">STAFF</div>
            <div class="portal-stat-num"><?php echo $staffCount; ?></div>
        </div>

        <div class="portal-stat-card">
            <div class="portal-stat-title">INVENTORY ITEMS</div>
            <div class="portal-stat-num"><?php echo $inventoryCount; ?></div>
        </div>
    </div>

    <div class="portal-section-card">
        <h3 class="portal-section-title">QUICK ACTIONS</h3>
        <div class="portal-btn-row">
            <a href="services.php" class="btn-quick-action">SERVICES</a>
            <a href="inventory.php" class="btn-quick-action">INVENTORY</a>
            <a href="reports.php" class="btn-quick-action">REPORTS</a>
        </div>
    </div>

<?php } elseif ($role == "receptionist") {
    $clientsCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM clients"));
    $todayAppts = mysqli_query($conn, "SELECT * FROM appointments WHERE appointment_date = '$today'");
    if ($todayAppts) {
        $todayCount = mysqli_num_rows($todayAppts);
    } else {
        $todayCount = 0;
    }
?>
    <div class="portal-welcome-box">
        <div>
            <h3>RECEPTIONIST DASHBOARD</h3>
            <p>Hello, <?php echo $name; ?>. Manage today's bookings and clients.</p>
        </div>
        <span class="qty-badge">RECEPTIONIST</span>
    </div>

    <div class="portal-cards-grid-2">
        <div class="portal-stat-card">
            <div class="portal-stat-title">TOTAL CLIENTS</div>
            <div class="portal-stat-num"><?php echo $clientsCount; ?></div>
        </div>

        <div class="portal-stat-card">
            <div class="portal-stat-title">TODAY'S APPOINTMENTS</div>
            <div class="portal-stat-num"><?php echo $todayCount; ?></div>
        </div>
    </div>

    <div class="portal-section-card">
        <h3 class="portal-section-title">QUICK ACTIONS</h3>
        <div class="portal-btn-row">
            <a href="appointments.php" class="btn-quick-action">APPOINTMENTS</a>
            <a href="clients.php" class="btn-quick-action">CLIENTS</a>
            <a href="payments.php" class="btn-quick-action">PAYMENTS</a>
        </div>
    </div>

    <div class="portal-section-card">
        <h3 class="portal-section-title">TODAY'S APPOINTMENTS</h3>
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
                        <td colspan="5" style="text-align:center; padding: 20px; color:#7a705e;">No appointments for today.</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<?php } elseif ($role == "stylist") {
    if (isset($_SESSION['stylist_id']) && $_SESSION['stylist_id'] != "") {
        $stylistId = $_SESSION['stylist_id'];
    } elseif (isset($_SESSION['user_id']) && $_SESSION['user_id'] != "") {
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
    <div class="portal-welcome-box">
        <div>
            <h3>STYLIST DASHBOARD</h3>
            <p>Hello, <?php echo $name; ?>. Here are your assigned appointments.</p>
        </div>
        <span class="qty-badge">STYLIST</span>
    </div>

    <div class="portal-section-card">
        <h3 class="portal-section-title">QUICK ACTIONS</h3>
        <div class="portal-btn-row">
            <a href="my_appointments.php" class="btn-quick-action">MY APPOINTMENTS</a>
            <a href="my_schedule.php" class="btn-quick-action">MY SCHEDULE</a>
        </div>
    </div>

    <div class="portal-section-card">
        <h3 class="portal-section-title">ASSIGNED APPOINTMENTS</h3>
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
                        <td colspan="6" style="text-align:center; padding: 20px; color:#7a705e;">No appointments assigned yet.</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<?php } else { ?>
    <div class="portal-section-card">
        <h3 class="portal-section-title">WELCOME</h3>
        <p style="color:#7a705e; margin:0;">Please log in with a valid role to view your dashboard.</p>
    </div>
<?php } ?>
</main>

<?php
include("includes/footer.php");
?>
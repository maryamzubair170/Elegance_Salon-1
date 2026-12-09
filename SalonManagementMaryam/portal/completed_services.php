<?php
include("includes/header.php");

$msg = "";

if (isset($_SESSION['stylist_id'])) {
    $stylistId = $_SESSION['stylist_id'];
} elseif (isset($_SESSION['user_id'])) {
    $stylistId = $_SESSION['user_id'];
} else {
    $stylistId = 0;
}

if (isset($_GET['complete_id'])) {
    $apptId = $_GET['complete_id'];
    mysqli_query(
        $conn,
        "UPDATE appointments SET status = 'Completed', completed_at = NOW() WHERE appointment_id = $apptId"
    );
    $msg = "Appointment marked as Completed!";
}

$activeQuery = "SELECT a.*, c.client_name, s.service_title, s.service_price
                FROM appointments a
                LEFT JOIN clients c ON a.client_id = c.client_id
                LEFT JOIN services s ON a.service_id = s.service_id
                WHERE a.status != 'Completed' AND a.status != 'Cancelled'";
if ($stylistId > 0) {
    $activeQuery .= " AND (a.stylist_id = $stylistId OR a.stylist_id IS NULL)";
}
$activeQuery .= " ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$activeAppts = mysqli_query($conn, $activeQuery);

$completedQuery = "SELECT a.*, c.client_name, s.service_title, s.service_price
                   FROM appointments a
                   LEFT JOIN clients c ON a.client_id = c.client_id
                   LEFT JOIN services s ON a.service_id = s.service_id
                   WHERE a.status = 'Completed'";
if ($stylistId > 0) {
    $completedQuery .= " AND (a.stylist_id = $stylistId OR a.stylist_id IS NULL)";
}
$completedQuery .= " ORDER BY a.appointment_date DESC, a.appointment_time ";

$completedAppts = mysqli_query($conn, $completedQuery);
?>

<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>PENDING / IN-PROGRESS SERVICES</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CLIENT</th>
                        <th>SERVICE</th>
                        <th>DATE</th>
                        <th>TIME</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($activeAppts && mysqli_num_rows($activeAppts) > 0) {
                        while ($row = mysqli_fetch_array($activeAppts)) {
                            ?>
                            <tr>
                                <td><?php echo $row['appointment_id']; ?></td>
                                <td><?php echo $row['client_name']; ?></td>
                                <td><?php echo $row['service_title']; ?></td>
                                <td><?php echo $row['appointment_date']; ?></td>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><span class="qty-badge"><?php echo $row['status']; ?></span></td>
                                <td>
                                    <a href="completed_services.php?complete_id=<?php echo $row['appointment_id']; ?>"
                                       class="btn-quick-action">MARK COMPLETED</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:20px; color:#7a705e;">No pending services right now.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>COMPLETED SERVICES</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CLIENT</th>
                        <th>SERVICE</th>
                        <th>PRICE</th>
                        <th>DATE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($completedAppts && mysqli_num_rows($completedAppts) > 0) {
                        while ($done = mysqli_fetch_array($completedAppts)) {
                            ?>
                            <tr>
                                <td><?php echo $done['appointment_id']; ?></td>
                                <td><?php echo $done['client_name']; ?></td>
                                <td><?php echo $done['service_title']; ?></td>
                                <td>Rs. <?php echo $done['service_price']; ?></td>
                                <td><?php echo $done['appointment_date']; ?></td>
                                <td><span class="qty-badge">Completed</span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding:20px; color:#7a705e;">No completed services yet.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php
include("includes/footer.php");
?>
<?php
include("includes/header.php");

$role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : '';
$stylistId = isset($_SESSION['stylist_id']) ? (int)$_SESSION['stylist_id'] : 0;

if (isset($_GET['date']) && $_GET['date'] != '') {
    $selectedDate = mysqli_real_escape_string($conn, $_GET['date']);
} else {
    $selectedDate = date('Y-m-d');
}

$sql = "SELECT a.*, c.client_name, s.service_title
        FROM appointments a
        LEFT JOIN clients c ON a.client_id = c.client_id
        LEFT JOIN services s ON a.service_id = s.service_id
        WHERE a.appointment_date = '$selectedDate'";

if ($role === 'stylist') {
    $sql .= " AND a.stylist_id = $stylistId";
}

$sql .= " ORDER BY a.appointment_time";
$result = mysqli_query($conn, $sql);
?>
<main class="main-content">
    <div class="card">
        <div class="card-top">
            <h3>MY SCHEDULE</h3>
        </div>
        <form method="GET">
            <div class="form-group mb-2">
                <label>SELECT DATE</label>
                <input type="date" name="date" value="<?php echo $selectedDate; ?>" class="form-control">
            </div>
            <button type="submit" class="btn-quick-action">VIEW SCHEDULE</button>
        </form>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>SCHEDULE FOR <?php echo $selectedDate; ?></h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>TIME</th>
                        <th>CLIENT</th>
                        <th>SERVICE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_array($result)) {
                    ?>
                            <tr>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><?php echo $row['client_name']; ?></td>
                                <td><?php echo $row['service_title']; ?></td>
                                <td><span class="qty-badge"><?php echo $row['status']; ?></span></td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:20px; color:#7a706a;">No scheduled appointments for this date</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php
include("includes/footer.php");
?>
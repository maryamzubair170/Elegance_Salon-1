<?php
include("includes/header.php");

if (isset($_GET['date']) &&$_GET['date'] != '') {
    $selectedDate =$_GET['date'];
} else {
    $selectedDate = date('Y-m-d');
}

$sql = "SELECT a.*, c.client_name, s.service_title, st.stylist_name
        FROM appointments a
        LEFT JOIN clients c ON a.client_id = c.client_id
        LEFT JOIN services s ON a.service_id = s.service_id
        LEFT JOIN stylists st ON a.stylist_id = st.stylist_id
        WHERE a.appointment_date = '$selectedDate'
        ORDER BY a.appointment_time ASC";

$result = mysqli_query($conn,$sql);
?>

<main class="main-content">

    <div class="card">
        <div class="card-top">
            <h3>APPOINTMENT CALENDAR</h3>
        </div>
        <form method="GET">
            <div class="form-group mb-2">
                <label>SELECT DATE</label>
                <input type="date" name="date" value="<?php echo $selectedDate; ?>" class="form-control">
            </div>
            <button type="submit" class="btn-quick-action">VIEW DATE</button>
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
                        <th>STYLIST</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_array($result)) {
                            if ($row['stylist_name'] != '') {
                                $stylist =$row['stylist_name'];
                            } else {
                                $stylist = 'Not Assigned';
                            }
                            ?>
                            <tr>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><?php echo $row['client_name']; ?></td>
                                <td><?php echo $row['service_title']; ?></td>
                                <td><?php echo $stylist; ?></td>
                                <td><span class="qty-badge"><?php echo $row['status']; ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:20px; color:#7a705e;">No appointments on this date.</td>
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
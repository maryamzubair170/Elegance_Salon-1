<?php
include("includes/header.php");

if (isset($_POST['update_status'])) {
    $id = $_POST['bill_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE billings SET status = '$status' WHERE id = '$id'");
    header("Location: all_billings.php");
    exit();
}

$query = "SELECT * FROM billings ";
$result = mysqli_query($conn, $query);

$bills = 0;
$total_amount = 0;

if ($result && mysqli_num_rows($result) > 0) {
    $total_bills = mysqli_num_rows($result);
    while ($row = mysqli_fetch_assoc($result)) {
        $bills_rows[] = $row;
        $total_amount += $row['service_amount'];
    }
}
?>

    
    

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 card">
            <h3 class="page-title mb-0">ALL BILLINGS</h3>
            <span class="text-muted small">ELEGANCE SALON PORTAL</span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="summary-card">
                    <div class="summary-label">TOTAL BILLS</div>
                    <div class="summary-value"><?php echo $total_bills; ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="summary-card">
                    <div class="summary-label">TOTAL BILLING AMOUNT</div>
                    <div class="summary-value">PKR <?php echo number_format($total_amount, 2); ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>CLIENT ID</th>
                            <th>CLIENT NAME</th>
                            <th>SERVICE</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>DATE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($bills_rows) > 0) { ?>
                            <?php foreach ($bills_rows as $index => $row) { ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo $row['client_id']; ?></td>
                                    <td><?php echo $row['client_name']; ?></td>
                                    <td><?php echo $row['service_name']; ?></td>
                                    <td>PKR <?php echo $row['service_amount']; ?></td>
                                    <td>
                                        <?php if (strtolower($row['status']) == 'paid') { ?>
                                            <span class="badge-paid">Paid</span>
                                        <?php } else { ?>
                                            <span class="badge-pending"><?php echo htmlspecialchars($row['status']); ?></span>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td>
                                        <form method="POST" action="" class="d-flex gap-1">
                                            <input type="hidden" name="bill_id" value="<?php echo $row['bill_id']; ?>">
                                            <select name="status" class="form-select form-select-sm" style="width: 115px;">
                                                <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>PENDING</option>
                                                <option value="Paid" <?php if ($row['status'] == 'Paid') echo 'selected'; ?>>PAID</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-sm btn-gold">SAVE</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No billing records found.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</body>
</html>
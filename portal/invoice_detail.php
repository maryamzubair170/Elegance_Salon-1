<?php

include("includes/header.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<p>Invalid Invoice ID</p>";
    include("includes/footer.php");
    exit;
}

$role = strtolower($_SESSION['role'] ?? '');
$msg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && $role === 'receptionist') {
    $new_status = ($_POST['status'] === 'Paid') ? 'Paid' : 'Pending';

    $q = mysqli_query($conn, "SELECT total_amount, stylist_id, status FROM invoices WHERE invoice_id = $id");
    $inv = mysqli_fetch_assoc($q);

    if ($inv) {
        mysqli_query($conn, "UPDATE invoices SET status = '$new_status' WHERE invoice_id = $id");

        
        if ($new_status === 'Paid' && ($inv['status'] ?? '') !== 'Paid') {
            $stylist_id = (int)$inv['stylist_id'];
            $commission = $inv['total_amount'] * 0.20;
            mysqli_query($conn, "INSERT INTO commissions (invoice_id, stylist_id, amount) VALUES ($id, $stylist_id, $commission)");
            $msg = "Status updated to Paid. 20% commission (Rs. $commission) added.";
        } else {
            $msg = "Status updated to $new_status.";
        }
    }
}

$res = mysqli_query($conn, "
    SELECT i.*, c.client_name, s.stylist_name
    FROM invoices i
    LEFT JOIN clients c ON i.client_id = c.client_id
    LEFT JOIN stylists s ON i.stylist_id = s.stylist_id
    WHERE i.invoice_id = $id
");
$invoice = mysqli_fetch_assoc($res);

if (!$invoice) {
    echo "<p>Invoice not found</p>";
    include("includes/footer.php");
    exit;
}

$status = $invoice['status'] ?? 'Pending';
$commission_20 = $invoice['total_amount'] * 0.20;
?>

<main class="main-content">
  <div class="card">
    <h3>Invoice: <?php echo $invoice['invoice_no']; ?></h3>
    <?php if ($msg != "") { echo "<p><b>$msg</b></p>"; } ?>

    <p><b>Client:</b> <?php echo $invoice['client_name'] ?? 'N/A'; ?></p>
    <p><b>Stylist:</b> <?php echo $invoice['stylist_name'] ?? 'N/A'; ?></p>
    <p><b>Service:</b> <?php echo $invoice['service_name']; ?></p>
    <p><b>Total Amount:</b> Rs. <?php echo $invoice['total_amount']; ?></p>
    <p><b>Status:</b> <?php echo $status; ?></p>
    <p><b>Stylist Commission (20%):</b> Rs. <?php echo $commission_20; ?></p>

    <?php if ($role === 'receptionist') { ?>
      <form method="POST">
        <select name="status">
          <option value="Pending" <?php if ($status == 'Pending') echo 'selected'; ?>>Pending</option>
          <option value="Paid" <?php if ($status == 'Paid') echo 'selected'; ?>>Paid</option>
        </select>
        <button type="submit" name="update_status" class="btn-gold">Update Status</button>
      </form>
    <?php } ?>

    <br>
    <a href="invoices.php" class="btn-gold">Back to Invoices</a>
  </div>
</main>

<?php include("includes/footer.php"); ?>
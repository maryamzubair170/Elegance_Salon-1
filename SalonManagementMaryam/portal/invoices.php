<?php
include("includes/header.php");


$msg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_invoice'])) {
    $invoice_no     = mysqli_real_escape_string($conn, $_POST['invoice_no']);
    $payment_id     = (int)$_POST['payment_id'];
    $client_id      = (int)$_POST['client_id'];
    $stylist_id     = (int)$_POST['stylist_id'];
    $service_name   = mysqli_real_escape_string($conn, $_POST['service_name']);
    $subtotal       = (float)$_POST['subtotal'];
    $discount       = (float)$_POST['discount'];
    $total_amount   = $subtotal - $discount;
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    $sql = "INSERT INTO invoices (invoice_no, payment_id, client_id, stylist_id, service_name, subtotal, discount, total_amount, payment_method, status)
            VALUES ('$invoice_no', $payment_id, $client_id, $stylist_id, '$service_name', $subtotal, $discount, $total_amount, '$payment_method', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Invoice added successfully.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}


$clients  = mysqli_query($conn, "SELECT * FROM clients");
$stylists = mysqli_query($conn, "SELECT stylist_id, stylist_name FROM stylists");

$invoices = mysqli_query($conn, "
    SELECT i.*, c.client_name, s.stylist_name
    FROM invoices i
    LEFT JOIN clients c ON i.client_id = c.client_id
    LEFT JOIN stylists s ON i.stylist_id = s.stylist_id
    ORDER BY i.invoice_id DESC
");
?>

<main class="main-content">
  <div class="card">
    <div class="card-top">
      <h3>INVOICES</h3>
    </div>

    <?php if ($msg != "") { echo "<p><b>$msg</b></p>"; } ?>

    <form method="POST" style="margin-bottom: 20px;">
      <input type="text" name="invoice_no" placeholder="Invoice No (e.g. INV-104)" required>
      <input type="number" name="payment_id" value="1" placeholder="Payment ID" required>

      <select name="client_id" required>
        <option value="">Select Client</option>
        <?php while ($c = mysqli_fetch_assoc($clients)) { ?>
          <option value="<?php echo $c['client_id']; ?>"><?php echo $c['client_name']; ?></option>
        <?php } ?>
      </select>

      <select name="stylist_id" required>
        <option value="">Select Stylist</option>
        <?php while ($st = mysqli_fetch_assoc($stylists)) { ?>
          <option value="<?php echo $st['stylist_id']; ?>"><?php echo $st['stylist_name']; ?></option>
        <?php } ?>
      </select>

      <input type="text" name="service_name" placeholder="Service Name" required>
      <input type="number" step="0.01" name="subtotal" placeholder="Subtotal" required>
      <input type="number" step="0.01" name="discount" value="0" placeholder="Discount" required>

      <select name="payment_method">
        <option value="Cash">Cash</option>
        <option value="Card">Card</option>
        <option value="Online">Online</option>
      </select>

      <button type="submit" name="add_invoice" class="btn-gold">+ CREATE INVOICE</button>
    </form>

    <table class="table" border="1" cellpadding="8" cellspacing="0" width="100%">
      <thead>
        <tr>
          <th>INVOICE #</th>
          <th>CLIENT</th>
          <th>STYLIST</th>
          <th>SERVICE</th>
          <th>DISCOUNT</th>
          <th>TOTAL</th>
          <th>STATUS</th>
          <th>ACTION</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($invoices) > 0) { ?>
          <?php while ($row = mysqli_fetch_assoc($invoices)) { ?>
            <tr>
              <td><?php echo $row['invoice_no']; ?></td>
              <td><?php echo $row['client_name'] ?? 'N/A'; ?></td>
              <td><?php echo $row['stylist_name'] ?? 'N/A'; ?></td>
              <td><?php echo $row['service_name']; ?></td>
              <td>Rs. <?php echo $row['discount']; ?></td>
              <td>Rs. <?php echo $row['total_amount']; ?></td>
              <td><?php echo $row['status'] ?? 'Pending'; ?></td>
              <td>
                <a href="invoice_detail.php?id=<?php echo $row['invoice_id']; ?>">VIEW / DETAIL</a>
              </td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="8">No invoices found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</main>

<?php include("includes/footer.php"); ?>
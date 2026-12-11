<?php
include("includes/header.php");

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_invoice'])) {
    $invoice_no = mysqli_real_escape_string($conn, $_POST['invoice_no']);
    $payment_id = (int)$_POST['payment_id'];
    $client_id = (int)$_POST['client_id'];
    $stylist_id = (int)$_POST['stylist_id'];
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $subtotal = (float)$_POST['subtotal'];
    $discount = (float)$_POST['discount'];
    $total_amount = $subtotal - $discount;
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    $sql = "INSERT INTO invoices (invoice_no, payment_id, client_id, stylist_id, service_name, subtotal, discount, total_amount, payment_method, status)
            VALUES ('$invoice_no', $payment_id, $client_id, $stylist_id, '$service_name', $subtotal, $discount, $total_amount, '$payment_method', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Invoice added successfully.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

$clients = mysqli_query($conn, "SELECT * FROM clients");
$stylists = mysqli_query($conn, "SELECT stylist_id, stylist_name FROM stylists");

$invoices = mysqli_query($conn, "SELECT i.*, c.client_name, s.stylist_name
    FROM invoices i
    LEFT JOIN clients c ON i.client_id = c.client_id
    LEFT JOIN stylists s ON i.stylist_id = s.stylist_id
    ORDER BY i.invoice_id DESC");
?>

<style>
.inv-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
    align-items: end;
}
.inv-btn-detail {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    background-color: #f3ead8;
    color: #5c4624;
    border: 1px solid #d6be8d;
    transition: 0.2s ease;
}
.inv-btn-detail:hover {
    background-color: #e6d5b5;
}
</style>

<main class="main-content">
    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>CREATE INVOICE</h3>
        </div>
        <form method="POST" class="inv-grid">
            <div class="form-group">
                <label>INVOICE NO</label>
                <input type="text" name="invoice_no" placeholder="e.g. INV-105" required class="form-control">
            </div>

            <div class="form-group">
                <label>PAYMENT ID</label>
                <input type="number" name="payment_id" value="1" placeholder="Payment ID" required class="form-control">
            </div>

            <div class="form-group">
                <label>CLIENT</label>
                <select name="client_id" required class="form-control">
                    <option value="">Select Client</option>
                    <?php while ($c = mysqli_fetch_assoc($clients)) { ?>
                        <option value="<?php echo $c['client_id']; ?>"><?php echo $c['client_name']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>STYLIST</label>
                <select name="stylist_id" required class="form-control">
                    <option value="">Select Stylist</option>
                    <?php while ($st = mysqli_fetch_assoc($stylists)) { ?>
                        <option value="<?php echo $st['stylist_id']; ?>"><?php echo $st['stylist_name']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>SERVICE NAME</label>
                <input type="text" name="service_name" placeholder="Service Name" required class="form-control">
            </div>

            <div class="form-group">
                <label>SUBTOTAL</label>
                <input type="number" step="0.01" name="subtotal" placeholder="Subtotal" required class="form-control">
            </div>

            <div class="form-group">
                <label>DISCOUNT</label>
                <input type="number" step="0.01" name="discount" value="0" placeholder="Discount" required class="form-control">
            </div>

            <div class="form-group">
                <label>PAYMENT METHOD</label>
                <select name="payment_method" class="form-control">
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="Online">Online</option>
                </select>
            </div>

            <div class="form-group mb-2">
                <button type="submit" name="add_invoice" class="btn-quick-action">CREATE INVOICE</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>ALL INVOICES</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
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
                    <?php if (mysqli_num_rows($invoices) > 0) {
                        while ($row = mysqli_fetch_assoc($invoices)) {
                    ?>
                        <tr>
                            <td><strong><?php echo $row['invoice_no']; ?></strong></td>
                            <td><?php echo $row['client_name'] ? $row['client_name'] : 'N/A'; ?></td>
                            <td><?php echo $row['stylist_name'] ? $row['stylist_name'] : 'N/A'; ?></td>
                            <td><?php echo $row['service_name']; ?></td>
                            <td>Rs. <?php echo $row['discount']; ?></td>
                            <td><strong>Rs. <?php echo $row['total_amount']; ?></strong></td>
                            <td><span class="qty-badge"><?php echo $row['status'] ? $row['status'] : 'Pending'; ?></span></td>
                            <td>
                                <a href="invoice_detail.php?id=<?php echo $row['invoice_id']; ?>" class="inv-btn-detail">VIEW / DETAIL</a>
                            </td>
                        </tr>
                    <?php }
                    } else { ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:24px; color:#7a705e;">No invoices found.</td>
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
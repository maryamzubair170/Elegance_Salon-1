<?php
include("includes/header.php");

$msg = "";

if (isset($_POST['save_payment'])) {
    $clientId = $_POST['client_id'];
    if (isset($_POST['appointment_id']) && $_POST['appointment_id'] != '') {
        $appointmentId = $_POST['appointment_id'];
    } else {
        $appointmentId = "NULL";
    }
    $serviceName = $_POST['service_name'];
    $amount = $_POST['amount'];
    if (isset($_POST['discount']) && $_POST['discount'] != '') {
        $discount = $_POST['discount'];
    } else {
        $discount = 0;
    }
    $method = $_POST['payment_method'];
    $status = $_POST['payment_status'];

    $finalAmount = $amount - $discount;
    if ($finalAmount < 0) {
        $finalAmount = 0;
    }

    $invNo = "INV-" . rand(1000, 9999);

    $paySql = "INSERT INTO payments (invoice_no, client_id, appointment_id, service_name, amount, payment_method, payment_status)
               VALUES ('$invNo', $clientId, $appointmentId, '$serviceName', $finalAmount, '$method', '$status')";

    if (mysqli_query($conn, $paySql)) {
        $invSql = "INSERT INTO invoices (invoice_no, client_id, service_name, discount, total_amount, payment_method)
                   VALUES ('$invNo', $clientId, '$serviceName', $discount, $finalAmount, '$method')";
        mysqli_query($conn, $invSql);

        $msg = "Payment saved! Invoice: $invNo";
    } else {
        $msg = "Could not save payment.";
    }
}

$clients = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_name ASC");
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY service_title ASC");
$payments = mysqli_query($conn, "SELECT p.*, c.client_name FROM payments p LEFT JOIN clients c ON p.client_id = c.client_id ORDER BY p.payment_id DESC");
?>

<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>RECORD PAYMENT</h3>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>CLIENT</label>
                <select name="client_id" required class="form-control">
                    <option value="">Select Client</option>
                    <?php
                    if ($clients) {
                        while ($c = mysqli_fetch_array($clients)) {
                            ?>
                            <option value="<?php echo $c['client_id']; ?>"><?php echo $c['client_name']; ?></option>
                            <?php
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>APPOINTMENT ID (OPTIONAL)</label>
                <input type="number" name="appointment_id" placeholder="e.g. 1" class="form-control">
            </div>

            <div class="form-group">
                <label>SERVICE NAME</label>
                <select name="service_name" required class="form-control">
                    <option value="">Select Service</option>
                    <?php
                    if ($services) {
                        while ($s = mysqli_fetch_array($services)) {
                            ?>
                            <option value="<?php echo $s['service_title']; ?>"><?php echo $s['service_title']; ?> (Rs. <?php echo $s['service_price']; ?>)</option>
                            <?php
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>SERVICE AMOUNT (RS.)</label>
                <input type="number" name="amount" min="1" required class="form-control">
            </div>

            <div class="form-group">
                <label>DISCOUNT (RS.)</label>
                <input type="number" name="discount" value="0" min="0" class="form-control">
            </div>

            <div class="form-group">
                <label>PAYMENT METHOD</label>
                <select name="payment_method" class="form-control">
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="Online Transfer">Online Transfer</option>
                </select>
            </div>

            <div class="form-group mb-2">
                <label>PAYMENT STATUS</label>
                <select name="payment_status" class="form-control">
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>

            <button type="submit" name="save_payment" class="btn-quick-action">SAVE PAYMENT</button>
        </form>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>PAYMENT HISTORY</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>INVOICE</th>
                        <th>CLIENT</th>
                        <th>SERVICE</th>
                        <th>AMOUNT</th>
                        <th>METHOD</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($payments && mysqli_num_rows($payments) > 0) {
                        while ($p = mysqli_fetch_array($payments)) {
                            ?>
                            <tr>
                                <td><?php echo $p['payment_id']; ?></td>
                                <td><?php echo $p['invoice_no']; ?></td>
                                <td><?php echo $p['client_name']; ?></td>
                                <td><?php echo $p['service_name']; ?></td>
                                <td>Rs. <?php echo $p['amount']; ?></td>
                                <td><?php echo $p['payment_method']; ?></td>
                                <td><span class="qty-badge"><?php echo $p['payment_status']; ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:20px; color:#7a705e;">No payments recorded yet.</td>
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
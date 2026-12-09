<?php
include("includes/header.php");

$stylistId = 0;
if (isset($_SESSION['stylist_id'])) {
    $stylistId = (int)$_SESSION['stylist_id'];
} elseif (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $sq = mysqli_query($conn, "SELECT stylist_id FROM stylists WHERE user_id = $uid LIMIT 1");
    if ($sq && $sr = mysqli_fetch_assoc($sq)) {
        $stylistId = (int)$sr['stylist_id'];
    }
} elseif (isset($_GET['stylist_id'])) {
    $stylistId = (int)$_GET['stylist_id'];
}

$commissionRate = 20;

$sql = "SELECT cm.amount AS commission_earned, cm.created_at, i.invoice_no, i.service_name, i.total_amount, c.client_name
        FROM commissions cm
        LEFT JOIN invoices i ON cm.invoice_id = i.invoice_id
        LEFT JOIN clients c ON i.client_id = c.client_id
        WHERE LOWER(i.status) = 'paid'";

if ($stylistId > 0) {
    $sql .= " AND cm.stylist_id = $stylistId";
}

$sql .= " ORDER BY cm.commission_id DESC";

$result = mysqli_query($conn, $sql);

$totalServiceAmount = 0;
$totalCommission = 0;
$rows = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $price = (float)$row['total_amount'];
        $earned = (float)$row['commission_earned'];
        $row['commission_earned'] = $earned;
        $rows[] = $row;

        $totalServiceAmount = $totalServiceAmount + $price;
        $totalCommission = $totalCommission + $earned;
    }
}
?>

<main class="main-content">
  <div class="card">
    <div class="card-top">
      <h3>MY COMMISSIONS SUMMARY</h3>
    </div>
    <p><strong>Commission Rate:</strong> <?php echo $commissionRate; ?>%</p>
    <p><strong>Total Paid Services Value:</strong> Rs. <?php echo $totalServiceAmount; ?></p>
    <p><strong>Total Commission Earned:</strong> Rs. <?php echo $totalCommission; ?></p>
  </div>

  <div class="card">
    <div class="card-top">
      <h3>COMMISSION BREAKDOWN</h3>
    </div>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr>
            <th>#</th>
            <th>DATE</th>
            <th>CLIENT</th>
            <th>SERVICE</th>
            <th>SERVICE PRICE</th>
            <th>COMMISSION (<?php echo $commissionRate; ?>%)</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (count($rows) > 0) {
              $count = 1;
              foreach ($rows as $item) {
          ?>
                <tr>
                  <td><?php echo $count; ?></td>
                  <td><?php echo $item['created_at']; ?></td>
                  <td><?php echo $item['client_name']; ?></td>
                  <td><?php echo $item['service_name']; ?></td>
                  <td>Rs. <?php echo $item['total_amount']; ?></td>
                  <td><span class="qty-badge">Rs. <?php echo $item['commission_earned']; ?></span></td>
                </tr>
          <?php
                  $count++;
              }
          } else {
          ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:20px; color:#7a705a;">No paid commissions yet.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include("includes/footer.php"); ?>
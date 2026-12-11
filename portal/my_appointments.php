<?php
include("includes/header.php");

$role = strtolower($_SESSION['role'] ?? '');
$isAdmin = ($role === 'admin');

$stylistId = 0;
$stylistName = "Stylist";

if ($isAdmin) {
    $stylistName = "All Stylists (Admin)";
    if (isset($_GET['stylist_id']) && (int)$_GET['stylist_id'] > 0) {
        $stylistId = (int)$_GET['stylist_id'];
    }
} else {
    if (isset($_SESSION['stylist_id']) && (int)$_SESSION['stylist_id'] > 0) {
        $stylistId = (int)$_SESSION['stylist_id'];
    } elseif (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0) {
        $uid = (int)$_SESSION['user_id'];
        $sq = mysqli_query($conn, "SELECT stylist_id, stylist_name FROM stylists WHERE user_id = $uid LIMIT 1");
        if ($sq && $sr = mysqli_fetch_assoc($sq)) {
            $stylistId = (int)$sr['stylist_id'];
            $stylistName = $sr['stylist_name'];
        }
    }

    if ($stylistId > 0 && $stylistName === "Stylist") {
        $nq = mysqli_query($conn, "SELECT stylist_name FROM stylists WHERE stylist_id = $stylistId LIMIT 1");
        if ($nq && $nr = mysqli_fetch_assoc($nq)) {
            $stylistName = $nr['stylist_name'];
        }
    }
}

$today = date('Y-m-d');

$sql = "SELECT a.*, c.client_name, s.service_title, s.service_price, st.stylist_name, i.total_amount, i.status AS invoice_status
        FROM appointments a
        LEFT JOIN clients c ON a.client_id = c.client_id
        LEFT JOIN services s ON a.service_id = s.service_id
        LEFT JOIN stylists st ON a.stylist_id = st.stylist_id
        LEFT JOIN invoices i ON i.client_id = a.client_id AND i.stylist_id = a.stylist_id";

if (!$isAdmin) {
    $sql .= " WHERE a.stylist_id = $stylistId";
} elseif ($stylistId > 0) {
    $sql .= " WHERE a.stylist_id = $stylistId";
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time";

$result = mysqli_query($conn, $sql);

$totalOrders = 0;
$todayCount = 0;
$paidTotal = 0;
$pendingTotal = 0;
$allBookings = array();
$todayBookings = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $totalOrders++;
        $amount = !empty($row['total_amount']) ? (float)$row['total_amount'] : (float)$row['service_price'];
        $status = !empty($row['invoice_status']) ? $row['invoice_status'] : 'Pending';
        $rowStylist = !empty($row['stylist_name']) ? $row['stylist_name'] : 'N/A';

        $row['display_amount'] = $amount;
        $row['display_status'] = $status;
        $row['display_stylist'] = $rowStylist;

        if (strtolower($status) == 'paid') {
            $paidTotal = $paidTotal + $amount;
        } else {
            $pendingTotal = $pendingTotal + $amount;
        }

        if ($row['appointment_date'] == $today) {
            $todayCount++;
            $todayBookings[] = $row;
        }

        $allBookings[] = $row;
    }
}
?>

<main class="main-content">
  <div class="card">
    <div class="card-top">
      <h3><?php echo $isAdmin ? 'ADMIN - ALL STYLISTS ORDERS SUMMARY' : $stylistName . ' - TODAY & ORDERS SUMMARY'; ?></h3>
    </div>
    <p><strong>Viewing As:</strong> <?php echo $isAdmin ? 'Admin (All Stylists)' : $stylistName; ?></p>
    <p><strong>Total Orders:</strong> <?php echo $totalOrders; ?></p>
    <p><strong>Today's Appointments:</strong> <?php echo $todayCount; ?></p>
    <p><strong>Paid Amount:</strong> Rs. <?php echo $paidTotal; ?></p>
    <p><strong>Pending Amount:</strong> Rs. <?php echo $pendingTotal; ?></p>
  </div>

  <div class="card">
    <div class="card-top">
      <h3>TODAY'S SCHEDULE (<?php echo $today; ?>)</h3>
    </div>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr>
            <th>#</th>
            <th>TIME</th>
            <th>CLIENT</th>
            <th>SERVICE</th>
            <th>STYLIST</th>
            <th>AMOUNT</th>
            <th>STATUS</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (count($todayBookings) > 0) {
              $i = 1;
              foreach ($todayBookings as $b) {
          ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $b['appointment_time']; ?></td>
                  <td><?php echo $b['client_name']; ?></td>
                  <td><?php echo $b['service_title']; ?></td>
                  <td><?php echo $b['display_stylist']; ?></td>
                  <td>Rs. <?php echo $b['display_amount']; ?></td>
                  <td><span class="qty-badge"><?php echo $b['display_status']; ?></span></td>
                </tr>
          <?php
                  $i++;
              }
          } else {
          ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:20px; color:#7a705a;">No appointments for today.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-top">
      <h3>ALL ORDERS & BOOKINGS</h3>
    </div>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr>
            <th>#</th>
            <th>DATE</th>
            <th>TIME</th>
            <th>CLIENT</th>
            <th>SERVICE</th>
            <th>STYLIST</th>
            <th>AMOUNT</th>
            <th>STATUS</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (count($allBookings) > 0) {
              $j = 1;
              foreach ($allBookings as $item) {
          ?>
                <tr>
                  <td><?php echo $j; ?></td>
                  <td><?php echo $item['appointment_date']; ?></td>
                  <td><?php echo $item['appointment_time']; ?></td>
                  <td><?php echo $item['client_name']; ?></td>
                  <td><?php echo $item['service_title']; ?></td>
                  <td><?php echo $item['display_stylist']; ?></td>
                  <td>Rs. <?php echo $item['display_amount']; ?></td>
                  <td><span class="qty-badge"><?php echo $item['display_status']; ?></span></td>
                </tr>
          <?php
                  $j++;
              }
          } else {
          ?>
            <tr>
              <td colspan="8" style="text-align:center; padding:20px; color:#7a705a;">No bookings found.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include("includes/footer.php"); ?>
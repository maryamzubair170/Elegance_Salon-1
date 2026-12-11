<?php
include("../config/db.php");

$msg = "";

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == "confirm") {
        mysqli_query($conn, "UPDATE appointments SET status = 'Confirmed' WHERE appointment_id = $id");
        $msg = "Appointment Confirmed!";
    }
    if ($action == "complete") {
        mysqli_query($conn, "UPDATE appointments SET status = 'Completed' WHERE appointment_id = $id");
        $msg = "Appointment Completed!";
    }
    if ($action == "cancel") {
        mysqli_query($conn, "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = $id");
        $msg = "Appointment Cancelled!";
    }
    if ($action == "delete") {
        mysqli_query($conn, "DELETE FROM appointments WHERE appointment_id = $id");
        $msg = "Appointment Deleted!";
    }
}

$sql = "SELECT a.*, c.client_name, c.client_phone, s.service_title
        FROM appointments a
        LEFT JOIN clients c ON a.client_id = c.client_id
        LEFT JOIN services s ON a.service_id = s.service_id
        ORDER BY a.appointment_date, a.appointment_time";

$result = mysqli_query($conn, $sql);
$totalCount = 0;
if ($result) {
    $totalCount = mysqli_num_rows($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALL APPOINTMENTS - ELEGANCE SALON</title>
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            width: 100%;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #faf7f0;
            color: #2f281d;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            width: 100%;
            background-color: #ffffff;
            border-bottom: 2px solid #d4af37;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #7a5812;
            text-decoration: none;
        }
        .nav-links a {
            text-decoration: none;
            color: #4b3a16;
            font-size: 14px;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 6px;
            margin-left: 10px;
        }
        .nav-links a:hover,
        .nav-links a.active {
            background-color: #f6eed9;
            color: #8a6210;
        }
        .main-content {
            flex: 1 0 auto;
            width: 100%;
            max-width: 1200px;
            margin: 28px auto;
            padding: 0 20px;
        }
        .page-title h2 {
            margin: 0 0 5px;
            color: #6b4d10;
            font-size: 24px;
        }
        .page-title p {
            margin: 0 0 18px;
            color: #7a705e;
            font-size: 14px;
        }
        .msg-box {
            background-color: #fbf3df;
            border: 1px solid #d9b66c;
            color: #694b0e;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .card-box {
            background-color: #ffffff;
            border: 1px solid #e5d19e;
            border-radius: 10px;
            overflow: hidden;
        }
        .card-top {
            background-color: #fbf7ed;
            border-bottom: 1px solid #ead8aa;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-top h3 {
            margin: 0;
            font-size: 18px;
            color: #755412;
        }
        .count-text {
            font-size: 13px;
            font-weight: bold;
            color: #7a5207;
            background-color: #f6e4be;
            border: 1px solid #dcb974;
            padding: 4px 12px;
            border-radius: 15px;
        }
        .table-box {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }
        th {
            background-color: #f6efe0;
            color: #4d380f;
            text-align: left;
            padding: 12px 14px;
            font-size: 13px;
            border-bottom: 1px solid #e2cba0;
        }
        td {
            padding: 12px 14px;
            font-size: 14px;
            border-bottom: 1px solid #f1e7d2;
            vertical-align: middle;
        }
        tr:hover {
            background-color: #fdfaf3;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        .st-confirmed {
            background-color: #f6e4be;
            color: #7a5207;
            border: 1px solid #dcb974;
        }
        .st-completed {
            background-color: #eae4c4;
            color: #464413;
            border: 1px solid #c4ba84;
        }
        .st-cancelled {
            background-color: #f8ddd7;
            color: #87291b;
            border: 1px solid #df9f92;
        }
        .st-pending {
            background-color: #f3efe6;
            color: #5c5240;
            border: 1px solid #d5cbb8;
        }
        .action-btns {
            display: flex;
            gap: 6px;
        }
        .btn-gold {
            padding: 5px 10px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            background-color: #fffdf7;
            color: #6d4f10;
            border: 1px solid #d2af64;
            white-space: nowrap;
        }
        .btn-gold:hover {
            background-color: #d4af37;
            color: #ffffff;
        }
        .btn-del {
            padding: 5px 10px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            background-color: #fff9f8;
            color: #962d1e;
            border: 1px solid #dea297;
            white-space: nowrap;
        }
        .btn-del:hover {
            background-color: #b53725;
            color: #ffffff;
        }
        .footer-bar {
            display: block;
            width: 100%;
            flex-shrink: 0;
            background-color: #ffffff;
            border-top: 2px solid #e7d6ab;
            padding: 18px 20px;
            text-align: center;
            color: #75684e;
            font-size: 13px;
        }
    </style>
</head>
<body>

<header class="topbar">
    <a href="admin_dashboard.php" class="brand">ELEGANCE SALON</a>
    <nav class="nav-links">
        <a href="admin_dashboard.php">DASHBOARD</a>
        <a href="all_appointments.php" class="active">APPOINTMENTS</a>
        <a href="all_inventory.php">INVENTORY</a>
        <a href="../index.php">WEBSITE</a>
    </nav>
</header>

<main class="main-content">
    <div class="page-title">
        <h2>ALL APPOINTMENTS</h2>
        <p>ELEGANCE SALON APPOINTMENTS OVERVIEW</p>
    </div>

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card-box">
        <div class="card-top">
            <h3>APPOINTMENTS QUEUE</h3>
            <span class="count-text">Total: <?php echo $totalCount; ?></span>
        </div>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CLIENT</th>
                        <th>PHONE</th>
                        <th>SERVICE</th>
                        <th>DATE</th>
                        <th>TIME</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $rowId = $row['appointment_id'];
                            $status = $row['status'];
                            $badgeClass = "st-pending";
                            if ($status == "CONFIRMED") {
                                $badgeClass = "st-confirmed";
                            }
                            if ($status == "COMPLETED") {
                                $badgeClass = "st-completed";
                            }
                            if ($status == "CANCELLED") {
                                $badgeClass = "st-cancelled";
                            }
                    ?>
                        <tr>
                            <td><?php echo $rowId; ?></td>
                            <td><strong><?php echo $row['client_name']; ?></strong></td>
                            <td><?php echo $row['client_phone']; ?></td>
                            <td><?php echo $row['service_title']; ?></td>
                            <td><?php echo $row['appointment_date']; ?></td>
                            <td><?php echo $row['appointment_time']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $badgeClass; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="all_appointments.php?action=confirm&id=<?php echo $rowId; ?>" class="btn-gold">CONFIRM</a>
                                    <a href="all_appointments.php?action=complete&id=<?php echo $rowId; ?>" class="btn-gold">COMPLETE</a>
                                    <a href="all_appointments.php?action=cancel&id=<?php echo $rowId; ?>" class="btn-gold">CANCEL</a>
                                    <a href="all_appointments.php?action=delete&id=<?php echo $rowId; ?>" class="btn-del" onclick="return confirm('Delete this appointment?');">DELETE</a>
                                </div>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:24px; color:#7a705e;">No appointments found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<footer class="footer-bar">
    &copy; <?php echo date("Y"); ?> Elegance Salon. All rights reserved.
</footer>

</body>
</html>
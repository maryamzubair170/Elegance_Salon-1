<?php
include("includes/header.php");

$msg = "";

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $act = $_GET['action'];

    if ($act == 'complete') {
        mysqli_query($conn, "UPDATE appointments SET status = 'Completed' WHERE appointment_id = '$id'");
        $msg = "Appointment marked as Completed.";
    } elseif ($act == 'cancel') {
        mysqli_query($conn, "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = '$id'");
        $msg = "Appointment marked as Cancelled.";
    }
}

$min_date = date('Y-m-01');
$max_date = date('Y-m-30');

if (isset($_POST['confirm_appointment'])) {
    $service_id = $_POST['service_id'];
    $stylist_id = $_POST['stylist_id'];
    $appointment_date = $_POST['appointment_date'];
    $client_name = $_POST['client_name'];
    $slot_raw = $_POST['appointment_time'];

    if ($slot_raw == "") {
        $msg = "Please select a time slot.";
    } elseif ($appointment_date < $min_date || $appointment_date > $max_date) {
        $msg = "Please select a date between $min_date and $max_date only.";
    } else {
        $session_email = isset($_SESSION['Email']) ? $_SESSION['Email'] : "";

        $res_client = mysqli_query($conn, "SELECT client_id FROM clients WHERE client_name = '$client_name' LIMIT 1");
        if ($res_client && mysqli_num_rows($res_client) > 0) {
            $row_client = mysqli_fetch_assoc($res_client);
            $client_id = $row_client['client_id'];
        } else {
            mysqli_query($conn, "INSERT INTO clients (client_name, client_phone, client_email) VALUES ('$client_name', '', '$session_email')");
            $client_id = mysqli_insert_id($conn);
        }

        $appointment_time = date("H:i:s", strtotime($slot_raw));

        $insert_query = "INSERT INTO appointments (client_id, service_id, stylist_id, appointment_date, appointment_time, status)
                         VALUES ('$client_id', '$service_id', '$stylist_id', '$appointment_date', '$appointment_time', 'Confirmed')";

        if (mysqli_query($conn, $insert_query)) {
            $msg = "Appointment confirmed successfully.";
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}

$slots = [
    "9:00 AM", "9:30 AM", "10:00 AM", "10:30 AM",
    "11:00 AM", "11:30 AM", "12:00 PM", "12:30 PM",
    "1:00 PM", "1:30 PM", "2:00 PM", "2:30 PM",
    "3:00 PM", "3:30 PM", "4:00 PM", "4:30 PM"
];

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$status_filter = "ALL";
if (isset($_GET['status'])) {
    $status_filter = $_GET['status'];
}

$page = 1;
if (isset($_GET['page']) && (int)$_GET['page'] > 0) {
    $page = (int)$_GET['page'];
}

$per_page = 5;
$conditions = [];

if ($search != "") {
    $conditions[] = "(c.client_name LIKE '%$search%' OR s.service_title LIKE '%$search%' OR st.stylist_name LIKE '%$search%')";
}

if ($status_filter != "" && $status_filter != "ALL") {
    $conditions[] = "a.status = '$status_filter'";
}

$role = "";
if (isset($_SESSION['role'])) {
    $role = strtolower(trim($_SESSION['role']));
}

if ($role != "admin" && $role != "receptionist" && $role != "stylist") {
    $fname = isset($_SESSION['fname']) ? trim($_SESSION['fname']) : "";
    $lname = isset($_SESSION['lname']) ? trim($_SESSION['lname']) : "";
    $full_name = trim($fname . " " . $lname);
    $email = isset($_SESSION['Email']) ? trim($_SESSION['Email']) : "";

    if ($email != "" && $full_name != "") {
        $conditions[] = "(c.client_email = '$email' OR c.client_name = '$full_name')";
    } elseif ($email != "") {
        $conditions[] = "c.client_email = '$email'";
    } elseif ($full_name != "") {
        $conditions[] = "c.client_name = '$full_name'";
    } else {
        $conditions[] = "1 = 0";
    }
}

$where_sql = "";
if (count($conditions) > 0) {
    $where_sql = " WHERE " . implode(" AND ", $conditions);
}

$from_sql = " FROM appointments a
              LEFT JOIN clients c ON a.client_id = c.client_id
              LEFT JOIN services s ON a.service_id = s.service_id
              LEFT JOIN stylists st ON a.stylist_id = st.stylist_id ";

$count_res = mysqli_query($conn, "SELECT COUNT(*) AS total " . $from_sql . $where_sql);
$count_row = mysqli_fetch_assoc($count_res);
$total_rows = (int)$count_row['total'];

$total_pages = 0;
if ($total_rows > 0) {
    $total_pages = ceil($total_rows / $per_page);
}

if ($page > $total_pages && $total_pages > 0) {
    $page = $total_pages;
}

$offset = ($page - 1) * $per_page;
?>

<style>
    .slot-btn.active-slot {
        background-color: #6b4423;
        color: #ffffff;
        border-color: #6b4423;
    }
    .status-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-confirmed, .status-booked {
        background-color: #fff3cd;
        color: #856404;
    }
    .status-completed {
        background-color: #d4edda;
        color: #155724;
    }
    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }
</style>

<div class="container-fluid py-4">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="bg-white border rounded p-4 shadow-sm">
                <h4 class="mb-3">Book New Appointment</h4>

                <?php if ($msg != "") { ?>
                    <div class="alert alert-info"><?php echo $msg; ?></div>
                <?php } ?>

                <form method="POST" action="" id="appointmentForm">
                    <div class="mb-3">
                        <label class="form-label">Service *</label>
                        <select name="service_id" class="form-select" required>
                            <option value="">-- Select Service --</option>
                            <?php
                            $srv_res = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id");
                            if ($srv_res && mysqli_num_rows($srv_res) > 0) {
                                while ($srv_row = mysqli_fetch_assoc($srv_res)) {
                                    $ssid = $srv_row['service_id'];
                                    $stitle = $srv_row['service_title'];
                                    echo "<option value='$ssid'>$stitle</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stylist / Specialist *</label>
                        <select name="stylist_id" class="form-select" required>
                            <option value="">-- Select Stylist --</option>
                            <?php
                            $sty_res = mysqli_query($conn, "SELECT * FROM stylists ORDER BY stylist_id");
                            if ($sty_res && mysqli_num_rows($sty_res) > 0) {
                                while ($sty_row = mysqli_fetch_assoc($sty_res)) {
                                    $styd = $sty_row['stylist_id'];
                                    $slabel = $sty_row['stylist_name'] . " - " . $sty_row['stylist_speciality'];
                                    echo "<option value='$styd'>$slabel</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Date *</label>
                        <input type="date" name="appointment_date" id="appointment_date" class="form-control"
                               value="<?php echo date('Y-m-d'); ?>"
                               min="<?php echo $min_date; ?>"
                               max="<?php echo $max_date; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Client *</label>
                        <input type="text" name="client_name" class="form-control" placeholder="Enter client name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Available Time Slots *</label>
                        <input type="hidden" name="appointment_time" id="selectedSlot" required>
                        <div class="row g-2">
                            <?php foreach ($slots as $slot) { ?>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 slot-btn" onclick="pickSlot(this, '<?php echo $slot; ?>')">
                                        <?php echo $slot; ?>
                                    </button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <button type="submit" name="confirm_appointment" class="btn btn-dark w-100 mt-3">Confirm Appointment</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="bg-white border rounded p-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h4 class="mb-0">Appointments Queue</h4>

                    <form method="GET" action="" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search client, service or stylist" value="<?php echo $search; ?>">
                        <select name="status" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
                            <option value="ALL" <?php if ($status_filter == 'ALL') echo 'selected'; ?>>All Statuses</option>
                            <option value="Confirmed" <?php if ($status_filter == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                            <option value="Booked" <?php if ($status_filter == 'Booked') echo 'selected'; ?>>Booked</option>
                            <option value="Completed" <?php if ($status_filter == 'Completed') echo 'selected'; ?>>Completed</option>
                            <option value="Cancelled" <?php if ($status_filter == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-dark">Go</button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Stylist</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $list_sql = "SELECT a.*, c.client_name, s.service_title, st.stylist_name "
                                        . $from_sql . $where_sql .
                                        " ORDER BY a.appointment_id DESC LIMIT $offset, $per_page";

                            $res = mysqli_query($conn, $list_sql);

                            if ($res && mysqli_num_rows($res) > 0) {
                                while ($row = mysqli_fetch_assoc($res)) {
                                    $row_id = $row['appointment_id'];
                                    $st = $row['status'] != "" ? $row['status'] : "Confirmed";
                                    $stylist_name = $row['stylist_name'] != "" ? $row['stylist_name'] : "Not Assigned";

                                    $badge_class = "status-confirmed";
                                    if ($st == "Completed") {
                                        $badge_class = "status-completed";
                                    } elseif ($st == "Cancelled") {
                                        $badge_class = "status-cancelled";
                                    }

                                    $time_show = date("g:i A", strtotime($row['appointment_time']));
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo $row['appointment_date']; ?></strong><br>
                                            <small class="text-muted"><?php echo $time_show; ?></small>
                                        </td>
                                        <td><?php echo $row['client_name']; ?></td>
                                        <td><?php echo $row['service_title']; ?></td>
                                        <td><?php echo $stylist_name; ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $badge_class; ?>"><?php echo $st; ?></span>
                                        </td>
                                        <td>
                                            <a href="?action=complete&id=<?php echo $row_id; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>&page=<?php echo $page; ?>" class="btn btn-sm btn-outline-success mb-1">Complete</a>
                                            <a href="?action=cancel&id=<?php echo $row_id; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>&page=<?php echo $page; ?>" class="btn btn-sm btn-outline-danger mb-1">Cancel</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center text-muted'>No appointments found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">Showing <?php echo $total_rows; ?> appointment(s)</small>
                    <?php
                    $prev_page = $page > 1 ? $page - 1 : 1;
                    $next_page = $page < $total_pages ? $page + 1 : $total_pages;
                    $query_extra = "&search=" . urlencode($search) . "&status=" . urlencode($status_filter);
                    ?>
                    <div class="d-flex align-items-center gap-2">
                        <a href="?page=<?php echo $prev_page . $query_extra; ?>" class="btn btn-sm btn-outline-secondary <?php if ($page <= 1) echo 'disabled'; ?>">Prev</a>
                        <span class="small">Page <?php echo $page; ?> / <?php echo max(1, $total_pages); ?></span>
                        <a href="?page=<?php echo $next_page . $query_extra; ?>" class="btn btn-sm btn-outline-secondary <?php if ($page >= $total_pages) echo 'disabled'; ?>">Next</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function pickSlot(btn, timeValue) {
        document.getElementById("selectedSlot").value = timeValue;
        var allBtns = document.querySelectorAll(".slot-btn");
        for (var i = 0; i < allBtns.length; i++) {
            allBtns[i].classList.remove("active-slot");
        }
        btn.classList.add("active-slot");
    }

    document.getElementById("appointmentForm").addEventListener("submit", function (e) {
        if (document.getElementById("selectedSlot").value === "") {
            e.preventDefault();
            alert("Please select a time slot first.");
        }
    });
</script>

<?php
include("includes/footer.php");
?>
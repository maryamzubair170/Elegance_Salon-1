<?php
include("includes/header.php");

$msg = "";

$slots = [
    "10:00:00",
    "11:00:00",
    "12:00:00",
    "13:00:00",
    "14:00:00",
    "15:00:00",
    "16:00:00",
    "17:00:00",
    "18:00:00"
];

function normalizeSlotTime($timeStr) {
    $ts = strtotime(trim($timeStr));
    if ($ts === false) {
        return trim($timeStr);
    }
    return date("H:i:s", $ts);
}

// 1. DELETE APPOINTMENT
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delId = (int)$_GET['delete_id'];
    $delRes = mysqli_query($conn, "DELETE FROM appointments WHERE appointment_id = $delId");
    if ($delRes) {
        $msg = "Appointment deleted successfully!";
    } else {
        $msg = "Failed to delete appointment!";
    }
}

// 2. UPDATE APPOINTMENT
if (isset($_POST['update_app'])) {
    $editId = (int)$_POST['appointment_id'];
    $editStylist = (int)$_POST['stylist_id'];
    $editDate = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $editTime = normalizeSlotTime($_POST['appointment_time']);
    $editStatus = mysqli_real_escape_string($conn, $_POST['status']);
    $editTimeSafe = mysqli_real_escape_string($conn, $editTime);

    $conflictQuery = "SELECT * FROM appointments
                      WHERE stylist_id = $editStylist
                      AND appointment_date = '$editDate'
                      AND appointment_time = '$editTimeSafe'
                      AND status != 'Cancelled'
                      AND appointment_id != $editId";
    $conflictRes = mysqli_query($conn, $conflictQuery);

    if ($conflictRes && mysqli_num_rows($conflictRes) > 0) {
        $msg = "This time slot is already booked for this stylist!";
    } else {
        $updQuery = "UPDATE appointments
                     SET stylist_id = $editStylist,
                         appointment_date = '$editDate',
                         appointment_time = '$editTimeSafe',
                         status = '$editStatus'
                     WHERE appointment_id = $editId";
        if (mysqli_query($conn, $updQuery)) {
            $msg = "Appointment updated successfully!";
        } else {
            $msg = "Failed to update appointment!";
        }
    }
}

// 3. BOOK APPOINTMENT
if (isset($_POST['save_app'])) {
    $client_id = (int)$_POST['client_id'];
    $service_id = (int)$_POST['service_id'];
    $stylist_id = (int)$_POST['stylist_id'];
    $app_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $app_time = normalizeSlotTime($_POST['appointment_time']);
    $app_time_safe = mysqli_real_escape_string($conn, $app_time);
    $status = "Confirmed";

    $check_q = "SELECT * FROM appointments
                WHERE stylist_id = $stylist_id
                AND appointment_date = '$app_date'
                AND appointment_time = '$app_time_safe'
                AND status != 'Cancelled'";
    $check_res = mysqli_query($conn, $check_q);

    if ($check_res && mysqli_num_rows($check_res) > 0) {
        $msg = "This time slot is already booked for this stylist!";
    } else {
        $ins_q = "INSERT INTO appointments (client_id, service_id, stylist_id, appointment_date, appointment_time, status)
                  VALUES ($client_id, $service_id, $stylist_id, '$app_date', '$app_time_safe', '$status')";
        if (mysqli_query($conn, $ins_q)) {
            $msg = "Appointment booked successfully!";
        } else {
            $msg = "Failed to book appointment!";
        }
    }
}

// STYLIST AND DATE SELECTION (for Slot Check)
$sel_stylist = "";
if (isset($_POST['stylist_id']) && $_POST['stylist_id'] != "") {
    $sel_stylist = $_POST['stylist_id'];
} elseif (isset($_GET['stylist_id']) && $_GET['stylist_id'] != "") {
    $sel_stylist = $_GET['stylist_id'];
}

$sel_date = date('Y-m-d');
if (isset($_POST['appointment_date']) && $_POST['appointment_date'] != "") {
    $sel_date = $_POST['appointment_date'];
} elseif (isset($_GET['appointment_date']) && $_GET['appointment_date'] != "") {
    $sel_date = $_GET['appointment_date'];
}

// RECORD TO EDIT (if Edit clicked)
$editRow = null;
if (isset($_GET['edit_id']) && is_numeric($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $editQ = mysqli_query($conn, "SELECT * FROM appointments WHERE appointment_id = $editId LIMIT 1");
    if ($editQ && mysqli_num_rows($editQ) > 0) {
        $editRow = mysqli_fetch_assoc($editQ);
        $sel_stylist = $editRow['stylist_id'];
        $sel_date = $editRow['appointment_date'];
    }
}

// DATA FOR DROPDOWN LISTS
$clients_list = mysqli_query($conn, "SELECT * FROM clients");
$services_list = mysqli_query($conn, "SELECT * FROM services");
$stylists_list = mysqli_query($conn, "SELECT * FROM stylists");

// FETCH BOOKED SLOTS FOR SELECTED STYLIST AND DATE
$booked_map = [];
if ($sel_stylist !== "" && $sel_date !== "") {
    $selStylistSafe = (int)$sel_stylist;
    $selDateSafe = mysqli_real_escape_string($conn, $sel_date);

    $slot_q = "SELECT * FROM appointments
               WHERE stylist_id = $selStylistSafe
               AND appointment_date = '$selDateSafe'
               AND status != 'Cancelled'";
    $slot_res = mysqli_query($conn, $slot_q);
    while ($slot_res && $srow = mysqli_fetch_assoc($slot_res)) {
        $normTime = normalizeSlotTime($srow['appointment_time']);
        $booked_map[$normTime] = $srow;
    }
}

// ALL APPOINTMENTS LIST WITH INNER JOIN FOR MANAGE / UPDATE / DELETE
$all_apps_q = "SELECT
                   a.appointment_id,
                   a.client_id,
                   a.service_id,
                   a.stylist_id,
                   a.appointment_date,
                   a.appointment_time,
                   a.status,
                   c.client_name,
                   s.service_title,
                   st.stylist_name
               FROM appointments a
               INNER JOIN clients c ON a.client_id = c.client_id
               INNER JOIN services s ON a.service_id = s.service_id
               INNER JOIN stylists st ON a.stylist_id = st.stylist_id
               ORDER BY a.appointment_date , a.appointment_time ";
$all_apps = mysqli_query($conn, $all_apps_q);
?>

<main class="main-content">
    <h1>RECEPTIONIST APPOINTMENTS</h1>

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <?php if ($editRow) { ?>
        <div class="card">
            <div class="card-top">
                <h3>UPDATE APPOINTMENT #<?php echo (int)$editRow['appointment_id']; ?></h3>
            </div>
            <form method="POST">
                <input type="hidden" name="appointment_id" value="<?php echo (int)$editRow['appointment_id']; ?>">

                <div class="form-group">
                    <label>STYLIST</label>
                    <select name="stylist_id" class="form-control" required>
                        <?php
                        $stylists_edit = mysqli_query($conn, "SELECT * FROM stylists");
                        while ($st = mysqli_fetch_assoc($stylists_edit)) {
                            $selected = ($st['stylist_id'] == $editRow['stylist_id']) ? "selected" : "";
                            echo "<option value='" . $st['stylist_id'] . "' $selected>" . $st['stylist_name'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>DATE</label>
                    <input type="date" name="appointment_date" value="<?php echo $editRow['appointment_date']; ?>" class="form-control" required>
                </div>

                <div class="form-group mb-2">
                    <label>TIME SLOT</label>
                    <select name="appointment_time" class="form-control" required>
                        <?php
                        $currentNormTime = normalizeSlotTime($editRow['appointment_time']);
                        foreach ($slots as $s) {
                            $selSlot = ($s == $currentNormTime) ? "selected" : "";
                            echo "<option value='$s' $selSlot>$s</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label>STATUS</label>
                    <select name="status" class="form-control" required>
                        <?php
                        $statuses = ["Pending", "Confirmed", "Completed", "Cancelled"];
                        foreach ($statuses as $sttt) {
                            $selSt = ($sttt == $editRow['status']) ? "selected" : "";
                            echo "<option value='$sttt' $selSt>$sttt</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="action-btns">
                    <button type="submit" name="update_app" class="btn-quick-action">UPDATE APPOINTMENT</button>
                    <a href="book_appointments.php" class="btn-gold">CANCEL</a>
                </div>
            </form>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>BOOK APPOINTMENT FOR STYLIST</h3>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>CLIENT</label>
                <select name="client_id" class="form-control" required>
                    <option value="">-- Select Client --</option>
                    <?php while ($c = mysqli_fetch_assoc($clients_list)) { ?>
                        <option value="<?php echo $c['client_id']; ?>"><?php echo $c['client_name']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>SERVICE</label>
                <select name="service_id" class="form-control" required>
                    <option value="">-- Select Service --</option>
                    <?php while ($sv = mysqli_fetch_assoc($services_list)) { ?>
                        <option value="<?php echo $sv['service_id']; ?>"><?php echo $sv['service_title']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>STYLIST</label>
                <select name="stylist_id" class="form-control" required>
                    <option value="">-- Select Stylist --</option>
                    <?php while ($st1 = mysqli_fetch_assoc($stylists_list)) {
                        $sel1 = ($sel_stylist == $st1['stylist_id']) ? "selected" : "";
                    ?>
                        <option value="<?php echo $st1['stylist_id']; ?>" <?php echo $sel1; ?>><?php echo $st1['stylist_name']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>DATE</label>
                <input type="date" name="appointment_date" value="<?php echo $sel_date; ?>" class="form-control" required>
            </div>

            <div class="form-group mb-2">
                <label>TIME SLOT</label>
                <select name="appointment_time" class="form-control" required>
                    <?php foreach ($slots as $s) {
                        $isBooked = isset($booked_map[$s]);
                    ?>
                        <option value="<?php echo $s; ?>" <?php echo $isBooked ? "disabled" : ""; ?>>
                            <?php echo $s . " (" . ($isBooked ? "Booked" : "Available") . ")"; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" name="save_app" class="btn-quick-action">BOOK APPOINTMENT</button>
        </form>
    </div>

    <!-- STYLIST SLOTS CHECK FORM -->
    <div class="card">
        <div class="card-top">
            <h3>CHECK STYLIST SLOTS</h3>
        </div>
        <form method="GET">
            <div class="form-group">
                <label>STYLIST</label>
                <select name="stylist_id" class="form-control" required>
                    <option value="">-- Select Stylist --</option>
                    <?php
                    $stylists_check = mysqli_query($conn, "SELECT * FROM stylists");
                    while ($st2 = mysqli_fetch_assoc($stylists_check)) {
                        $sel2 = ($sel_stylist == $st2['stylist_id']) ? "selected" : "";
                    ?>
                        <option value="<?php echo $st2['stylist_id']; ?>" <?php echo $sel2; ?>><?php echo $st2['stylist_name']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group mb-2">
                <label>DATE</label>
                <input type="date" name="appointment_date" value="<?php echo $sel_date; ?>" class="form-control" required>
            </div>

            <button type="submit" class="btn-gold">VIEW SLOTS</button>
        </form>
    </div>

    <?php if ($sel_stylist !== "" && $sel_date !== "") { ?>
        <div class="card">
            <div class="card-top">
                <h3>STYLIST TIME SLOTS (<?php echo $sel_date; ?>)</h3>
            </div>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>TIME SLOT</th>
                            <th>STATUS</th>
                            <th>CLIENT ID</th>
                            <th>SERVICE ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($slots as $t) { ?>
                            <tr>
                                <td><strong><?php echo $t; ?></strong></td>
                                <td>
                                    <?php if (isset($booked_map[$t])) { ?>
                                        <span class="qty-badge">Booked</span>
                                    <?php } else { ?>
                                        <span class="qty-badge">Available</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo isset($booked_map[$t]) ? $booked_map[$t]['client_id'] : "-"; ?></td>
                                <td><?php echo isset($booked_map[$t]) ? $booked_map[$t]['service_id'] : "-"; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } ?>

    <!-- MANAGE APPOINTMENTS (UPDATE & DELETE) -->
    <div class="card">
        <div class="card-top">
            <h3>MANAGE APPOINTMENTS</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CLIENT</th>
                        <th>SERVICE</th>
                        <th>STYLIST</th>
                        <th>DATE</th>
                        <th>TIME</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($all_apps && mysqli_num_rows($all_apps) > 0) {
                        while ($ap = mysqli_fetch_assoc($all_apps)) {
                    ?>
                        <tr>
                            <td><?php echo (int)$ap['appointment_id']; ?></td>
                            <td><?php echo $ap['client_name']; ?></td>
                            <td><?php echo $ap['service_title']; ?></td>
                            <td><?php echo $ap['stylist_name']; ?></td>
                            <td><?php echo $ap['appointment_date']; ?></td>
                            <td><?php echo $ap['appointment_time']; ?></td>
                            <td><span class="qty-badge"><?php echo $ap['status']; ?></span></td>
                            <td>
                                <a href="book_appointments.php?edit_id=<?php echo (int)$ap['appointment_id']; ?>">Update</a>
                                <a href="book_appointments.php?delete_id=<?php echo (int)$ap['appointment_id']; ?>" onclick="return confirm('Delete this appointment?');">Delete</a>
                            </td>
                        </tr>
                    <?php }
                    } else { ?>
                        <tr>
                            <td colspan="8">No appointments found.</td>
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
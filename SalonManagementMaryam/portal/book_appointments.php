<?php
include("includes/header.php");

$msg = "";

// STYLIST TIME SLOTS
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


if (isset($_POST['save_app'])) {
    $client_id  = $_POST['client_id'];
    $service_id = $_POST['service_id'];
    $stylist_id = $_POST['stylist_id'];
    $app_date   = $_POST['appointment_date'];
    $app_time   = $_POST['appointment_time'];
    $status     = "Confirmed";

    $check_q = "SELECT * FROM appointments
                WHERE stylist_id = $stylist_id
                AND appointment_date = '$app_date'
                AND appointment_time = '$app_time'
                AND status != 'Cancelled'";
    $check_res = mysqli_query($conn, $check_q);

    if (mysqli_num_rows($check_res) > 0) {
        $msg = "This time slot is already booked for this stylist!";
    } else {
        $ins_q = "INSERT INTO appointments (client_id, service_id, stylist_id, appointment_date, appointment_time, status)
                  VALUES ($client_id, $service_id, $stylist_id, '$app_date', '$app_time', '$status')";
        if (mysqli_query($conn, $ins_q)) {
            $msg = "Appointment booked successfully!";
        } else {
            $msg = "Failed to book appointment!";
        }
    }
}

// STYLIST AND DATE SELECTION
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

// DATA FOR DROPDOWN LISTS
$clients_list  = mysqli_query($conn, "SELECT * FROM clients");
$services_list = mysqli_query($conn, "SELECT * FROM services");
$stylists_list = mysqli_query($conn, "SELECT * FROM stylists");

// FETCH BOOKED SLOTS FOR SELECTED STYLIST AND DATE
$booked_map = [];
if ($sel_stylist != "" && $sel_date != "") {
    $slot_q = "SELECT * FROM appointments
               WHERE stylist_id = $sel_stylist
               AND appointment_date = '$sel_date'
               AND status != 'Cancelled'";
    $slot_res = mysqli_query($conn, $slot_q);
    while ($row = mysqli_fetch_assoc($slot_res)) {
        $booked_map[$row['appointment_time']] = $row;
    }
}
?>

<h1>RECEPTIONIST APPOINTMENTS</h1>

<?php if ($msg != "") { ?>
    <div class="msg-box"><?php echo $msg; ?></div>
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
                    <option value="<?php echo $c['client_id']; ?>">
                        <?php echo $c['client_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>SERVICE</label>
            <select name="service_id" class="form-control" required>
                <option value="">-- Select Service --</option>
                <?php while ($sv = mysqli_fetch_assoc($services_list)) { ?>
                    <option value="<?php echo $sv['service_id']; ?>">
                        <?php echo $sv['service_title']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>STYLIST</label>
            <select name="stylist_id" class="form-control" required>
                <option value="">-- Select Stylist --</option>
                <?php while ($st = mysqli_fetch_assoc($stylists_list)) { ?>
                    <option value="<?php echo $st['stylist_id']; ?>" <?php if ($sel_stylist == $st['stylist_id']) { echo "selected"; } ?>>
                        <?php echo $st['stylist_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>DATE</label>
            <input type="date" name="appointment_date" value="<?php echo $sel_date; ?>" required class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>TIME SLOT</label>
            <select name="appointment_time" class="form-control" required>
                <?php foreach ($slots as $t) { ?>
                    <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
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
                ?>
                    <option value="<?php echo $st2['stylist_id']; ?>" <?php if ($sel_stylist == $st2['stylist_id']) { echo "selected"; } ?>>
                        <?php echo $st2['stylist_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>DATE</label>
            <input type="date" name="appointment_date" value="<?php echo $sel_date; ?>" required class="form-control">
        </div>

        <button type="submit" class="btn-gold">VIEW SLOTS</button>
    </form>
</div>

<?php if ($sel_stylist != "") { ?>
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
                        <td>
                            <?php
                            if (isset($booked_map[$t])) {
                                echo $booked_map[$t]['client_id'];
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if (isset($booked_map[$t])) {
                                echo $booked_map[$t]['service_id'];
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php } ?>

<?php include("includes/footer.php"); ?>
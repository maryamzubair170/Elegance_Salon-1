<?php
include ("includes/header.php");

$msg = "";

// Add یا Update Staff
if (isset($_POST['save_staff'])) {
    $name = $_POST['staff_name'];
    $role = $_POST['staff_role'];
    $phone = $_POST['staff_phone'];
    $email = $_POST['staff_email'];
    $status = $_POST['staff_status'];

    if ($_POST['staff_id'] != "") {
        $id = $_POST['staff_id'];
        $sql = "UPDATE staff SET staff_name='$name', staff_role='$role', staff_phone='$phone', staff_email='$email', staff_status='$status' WHERE staff_id=$id";
        $msg = mysqli_query($conn, $sql) ? "Staff updated successfully!" : "Update failed!";
    } else {
        $sql = "INSERT INTO staff (staff_name, staff_role, staff_phone, staff_email, staff_status) VALUES ('$name', '$role', '$phone', '$email', '$status')";
        $msg = mysqli_query($conn, $sql) ? "Staff added successfully!" : "Add failed!";
    }
}

// Active / Inactive Toggle
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'deactivate') {
        mysqli_query($conn, "UPDATE staff SET staff_status='Inactive' WHERE staff_id=$id");
        $msg = "Staff deactivated!";
    } elseif ($_GET['action'] == 'activate') {
        mysqli_query($conn, "UPDATE staff SET staff_status='Active' WHERE staff_id=$id");
        $msg = "Staff activated!";
    }
}

// Delete Staff
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM staff WHERE staff_id=$id");
    $msg = "Staff deleted successfully!";
}

// Edit کے لیے ریکارڈ لانا
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM staff WHERE staff_id=$id");
    $edit = mysqli_fetch_assoc($res);
}

// تمام Staff ریکارڈز لانا
$result = mysqli_query($conn, "SELECT * FROM staff ORDER BY staff_id DESC");
?>

<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <!-- ADD / EDIT STAFF FORM -->
    <div class="card">
        <div class="card-top">
            <h3><?php echo ($edit != null) ? "EDIT STAFF" : "ADD NEW STAFF"; ?></h3>
        </div>

        <form method="POST">
            <input type="hidden" name="staff_id" value="<?php echo ($edit != null) ? $edit['staff_id'] : ''; ?>">

            <div class="form-group">
                <label>STAFF NAME</label>
                <input type="text" name="staff_name" placeholder="e.g. Ayesha Khan"
                       value="<?php echo ($edit != null) ? $edit['staff_name'] : ''; ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label>ROLE</label>
                <input type="text" name="staff_role" placeholder="e.g. Stylist"
                       value="<?php echo ($edit != null) ? $edit['staff_role'] : ''; ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label>PHONE NUMBER</label>
                <input type="text" name="staff_phone" placeholder="e.g. 03001234567"
                       value="<?php echo ($edit != null) ? $edit['staff_phone'] : ''; ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label>EMAIL</label>
                <input type="email" name="staff_email" placeholder="e.g. staff@email.com"
                       value="<?php echo ($edit != null) ? $edit['staff_email'] : ''; ?>" required class="form-control">
            </div>

            <div class="form-group mb-2">
                <label>STAFF STATUS</label>
                <select name="staff_status" class="form-control" required>
                    <option value="Active" <?php if ($edit != null && $edit['staff_status'] == 'Active') echo 'selected'; ?>>Active</option>
                    <option value="Inactive" <?php if ($edit != null && $edit['staff_status'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                </select>
            </div>

            <button type="submit" name="save_staff" class="btn-quick-action">
                <?php echo ($edit != null) ? "UPDATE STAFF" : "ADD STAFF"; ?>
            </button>

            <?php if ($edit != null) { ?>
                <a href="staff_Management.php" class="btn-gold">CANCEL</a>
            <?php } ?>
        </form>
    </div>

    <!-- STAFF TABLE -->
    <div class="card">
        <div class="card-top">
            <h3>ALL STAFF</h3>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>STAFF NAME</th>
                        <th>ROLE</th>
                        <th>PHONE NUMBER</th>
                        <th>EMAIL</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rowId = 1;
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $rowId++; ?></td>
                            <td><strong><?php echo $row['staff_name']; ?></strong></td>
                            <td><?php echo $row['staff_role']; ?></td>
                            <td><?php echo $row['staff_phone']; ?></td>
                            <td><?php echo $row['staff_email']; ?></td>
                            <td>
                                <?php if ($row['staff_status'] == 'Active') { ?>
                                    <span class="qty-badge">Active</span>
                                <?php } else { ?>
                                    <span class="qty-badge">Inactive</span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="action-btns" style= "display: flex; gap: 8px; flex-wrap: wrap;">
                                    <a href="staff_Management.php?edit=<?php echo $row['staff_id']; ?>" class="btn-gold">EDIT</a>

                                    <?php if ($row['staff_status'] == 'Active') { ?>
                                        <a href="staff_Management.php?action=deactivate&id=<?php echo $row['staff_id']; ?>" class="btn-gold">DEACTIVATE</a>
                                    <?php } else { ?>
                                        <a href="staff_Management.php?action=activate&id=<?php echo $row['staff_id']; ?>" class="btn-gold">ACTIVATE</a>
                                    <?php } ?>

                                    <a href="staff_Management.php?delete=<?php echo $row['staff_id']; ?>" class="btn-del"
                                       onclick="return confirm('Delete this staff?');">DELETE</a>
                                </div>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:24px; color:#7a705e;">
                                No staff found.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include("includes/footer.php"); ?>
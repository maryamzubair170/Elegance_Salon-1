<?php
include("includes/header.php");


$msg = "";


if (isset($_POST['save_user'])) {
    $firstname = $_POST['user_firstname'];
    $lastname  = $_POST['user_lastname'];
    $email     = $_POST['user_email'];
    $role      = $_POST['user_role'];
    $password  = $_POST['user_password'];

    if ($_POST['user_id'] != "") {
        $id = $_POST['user_id'];

        if ($password != "") {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET user_firstname='$firstname', user_lastname='$lastname', user_email='$email', user_password='$password', user_role='$role' WHERE user_id=$id";
        } else {
            $sql = "UPDATE users SET user_firstname='$firstname', user_lastname='$lastname', user_email='$email', user_role='$role' WHERE user_id=$id";
        }

        if (mysqli_query($conn, $sql)) {
            $msg = "User updated successfully!";
        } else {
            $msg = "Update failed!";
        }
    } else {
        $password= password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (user_firstname, user_lastname, user_email, user_password, user_role) VALUES ('$firstname', '$lastname', '$email', '$password', '$role')";

        if (mysqli_query($conn, $sql)) {
            $msg = "User added successfully!";
        } else {
            $msg = "Add failed!";
        }
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE user_id=$id");
    $msg = "User deleted successfully!";
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE user_id=$id");
    $edit = mysqli_fetch_assoc($res);
}


$result = mysqli_query($conn, "SELECT * FROM users ORDER BY user_id ");
?>

<h1>USERS</h1>

<?php if ($msg != "") { ?>
    <div class="msg-box"><?php echo $msg; ?></div>
<?php } ?>


<div class="card">
    <div class="card-top">
        <h3><?php if ($edit != null) { echo "EDIT USER"; } else { echo "ADD NEW USER"; } ?></h3>
    </div>

    <form method="POST">
        <input type="hidden" name="user_id" value="<?php if ($edit != null) { echo $edit['user_id']; } ?>">

        <div class="form-group">
            <label>FIRST NAME</label>
            <input type="text" name="user_firstname" placeholder="e.g. Maryam"
                   value="<?php if ($edit != null) { echo $edit['user_firstname']; } ?>" required class="form-control">
        </div>

        <div class="form-group">
            <label>LAST NAME</label>
            <input type="text" name="user_lastname" placeholder="e.g. Zubair"
                   value="<?php if ($edit != null) { echo $edit['user_lastname']; } ?>" required class="form-control">
        </div>

        <div class="form-group">
            <label>EMAIL</label>
            <input type="email" name="user_email" placeholder="e.g. user@elegance.com"
                   value="<?php if ($edit != null) { echo $edit['user_email']; } ?>" required class="form-control">
        </div>

        <div class="form-group">
            <label>ROLE</label>
            <select name="user_role" class="form-control" required>
                <option value="admin" <?php if ($edit != null && $edit['user_role'] == 'admin') { echo 'selected'; } ?>>admin</option>
                <option value="receptionist" <?php if ($edit != null && $edit['user_role'] == 'receptionist') { echo 'selected'; } ?>>receptionist</option>
                <option value="stylist" <?php if ($edit != null && $edit['user_role'] == 'stylist') { echo 'selected'; } ?>>stylist</option>
                <option value="customer" <?php if ($edit != null && $edit['user_role'] == 'customer') { echo 'selected'; } ?>>customer</option>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>PASSWORD <?php if ($edit != null) { echo "(leave blank to keep current password)"; } ?></label>
            <input type="password" name="user_password" placeholder="Enter password"
                   class="form-control" <?php if ($edit == null) { echo "required"; } ?>>
        </div>

        <button type="submit" name="save_user" class="btn-quick-action">
            <?php if ($edit != null) { echo "UPDATE USER"; } else { echo "ADD USER"; } ?>
        </button>

        <?php if ($edit != null) { ?>
            <a href="users.php" class="btn-gold">CANCEL</a>
        <?php } ?>
    </form>
</div>

<!-- USERS TABLE -->
<div class="card">
    <div class="card-top">
        <h3>ALL USERS</h3>
    </div>

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>FIRST NAME</th>
                    <th>LAST NAME</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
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
                        <td><strong><?php echo $row['user_firstname']; ?></strong></td>
                        <td><?php echo $row['user_lastname']; ?></td>
                        <td><?php echo $row['user_email']; ?></td>
                        <td><span class="qty-badge"><?php echo $row['user_role']; ?></span></td>
                        <td>
                            <div class="action-btns" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="users.php?edit=<?php echo $row['user_id']; ?>" class="btn-gold">EDIT</a>
                                <a href="users.php?delete=<?php echo $row['user_id']; ?>" class="btn-del"
                                   onclick="return confirm('Delete this user?');">DELETE</a>
                            </div>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:24px; color:#7a705e;">
                            No users found.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("includes/footer.php"); ?>
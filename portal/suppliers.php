<?php
include("includes/header.php");

$msg = "";

// ADD NEW SUPPLIER
if (isset($_POST['add_supplier'])) {
    $supplier_name = $_POST['supplier_name'];
    $supplier_number = $_POST['supplier_number'];
    $supplier_address = $_POST['supplier_address'];
    $supplier_city = $_POST['supplier_city'];
    $supplier_status = (int)$_POST['supplier_status'];

    if ($supplier_name != "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO suppliers (supplier_name, supplier_number, supplier_address, supplier_city, supplier_status) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssi", $supplier_name, $supplier_number, $supplier_address, $supplier_city, $supplier_status);

        if (mysqli_stmt_execute($stmt)) {
            $msg = "New supplier added successfully!";
        } else {
            $msg = "Error adding supplier!";
        }
        mysqli_stmt_close($stmt);
    }
}

// UPDATE SUPPLIER
if (isset($_POST['update_supplier'])) {
    $edit_id = (int)$_POST['supplier_id'];
    $supplier_name = mysqli_real_escape_string($conn, $_POST['supplier_name']);
    $supplier_number = mysqli_real_escape_string($conn, $_POST['supplier_number']);
    $supplier_address = mysqli_real_escape_string($conn, $_POST['supplier_address']);
    $supplier_city = mysqli_real_escape_string($conn, $_POST['supplier_city']);
    $supplier_status = (int)$_POST['supplier_status'];

    $upd = mysqli_query($conn, "UPDATE suppliers SET
        supplier_name = '$supplier_name',
        supplier_number = '$supplier_number',
        supplier_address = '$supplier_address',
        supplier_city = '$supplier_city',
        supplier_status = $supplier_status
        WHERE supplier_id = $edit_id");

    if ($upd) {
        $msg = "Supplier updated successfully!";
    } else {
        $msg = "Error updating supplier!";
    }
}

// SUPPLIER ACTIONS
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == "activate") {
        mysqli_query($conn, "UPDATE suppliers SET supplier_status = 1 WHERE supplier_id = $id");
        $msg = "Supplier activated!";
    }

    if ($action == "deactivate") {
        mysqli_query($conn, "UPDATE suppliers SET supplier_status = 0 WHERE supplier_id = $id");
        $msg = "Supplier deactivated!";
    }

    if ($action == "delete") {
        mysqli_query($conn, "DELETE FROM suppliers WHERE supplier_id = $id");
        $msg = "Supplier deleted!";
    }
}

// RECORD TO EDIT
$editRow = null;
if (isset($_GET['edit_id']) && is_numeric($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $editRes = mysqli_query($conn, "SELECT * FROM suppliers WHERE supplier_id = $editId LIMIT 1");
    if ($editRes && mysqli_num_rows($editRes) > 0) {
        $editRow = mysqli_fetch_assoc($editRes);
    }
}

// FETCH SUPPLIERS
$sql = "SELECT * FROM suppliers ORDER BY supplier_id";
$result = mysqli_query($conn, $sql);
?>

<style>
.action-btns {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.sup-btn {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    transition: 0.2s ease;
}
.sup-btn-edit {
    background-color: #f3ead8;
    color: #5c4624;
    border-color: #d6be8d;
}
.sup-btn-edit:hover {
    background-color: #e6d5b5;
}
.sup-btn-status {
    background-color: #faf6ee;
    color: #7a705e;
    border-color: #d8ccb8;
}
.sup-btn-status:hover {
    background-color: #efe7d8;
}
.sup-btn-del {
    background-color: #6e473b;
    color: #fff8f0;
    border-color: #5a382e;
}
.sup-btn-del:hover {
    background-color: #58372d;
}
</style>

<main class="main-content">
    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <?php if ($editRow) { ?>
        <!-- EDIT SUPPLIER FORM -->
        <div class="card">
            <div class="card-top">
                <h3>EDIT SUPPLIER</h3>
            </div>
            <form method="POST">
                <input type="hidden" name="supplier_id" value="<?php echo $editRow['supplier_id']; ?>">

                <div class="form-group">
                    <label>SUPPLIER NAME</label>
                    <input type="text" name="supplier_name" value="<?php echo $editRow['supplier_name']; ?>" required class="form-control">
                </div>

                <div class="form-group">
                    <label>SUPPLIER NUMBER</label>
                    <input type="text" name="supplier_number" value="<?php echo $editRow['supplier_number']; ?>" required class="form-control">
                </div>

                <div class="form-group">
                    <label>SUPPLIER ADDRESS</label>
                    <input type="text" name="supplier_address" value="<?php echo $editRow['supplier_address']; ?>" required class="form-control">
                </div>

                <div class="form-group">
                    <label>SUPPLIER CITY</label>
                    <input type="text" name="supplier_city" value="<?php echo $editRow['supplier_city']; ?>" required class="form-control">
                </div>

                <div class="form-group mb-2">
                    <label>SUPPLIER STATUS</label>
                    <select name="supplier_status" class="form-control" required>
                        <option value="1" <?php echo ($editRow['supplier_status'] == 1) ? "selected" : ""; ?>>Active</option>
                        <option value="0" <?php echo ($editRow['supplier_status'] == 0) ? "selected" : ""; ?>>Inactive</option>
                    </select>
                </div>

                <div class="action-btns">
                    <button type="submit" name="update_supplier" class="btn-quick-action">UPDATE SUPPLIER</button>
                    <a href="suppliers.php" class="sup-btn sup-btn-status">CANCEL</a>
                </div>
            </form>
        </div>
    <?php } else { ?>
        <!-- ADD SUPPLIER FORM -->
        <div class="card">
            <div class="card-top">
                <h3>ADD NEW SUPPLIER</h3>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>SUPPLIER NAME</label>
                    <input type="text" name="supplier_name" placeholder="e.g. Beauty World Traders" required class="form-control">
                </div>

                <div class="form-group">
                    <label>SUPPLIER NUMBER</label>
                    <input type="text" name="supplier_number" placeholder="e.g. 03001234567" required class="form-control">
                </div>

                <div class="form-group">
                    <label>SUPPLIER ADDRESS</label>
                    <input type="text" name="supplier_address" placeholder="e.g. Tariq Road" required class="form-control">
                </div>

                <div class="form-group">
                    <label>SUPPLIER CITY</label>
                    <input type="text" name="supplier_city" placeholder="e.g. Karachi" required class="form-control">
                </div>

                <div class="form-group mb-2">
                    <label>SUPPLIER STATUS</label>
                    <select name="supplier_status" class="form-control" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button type="submit" name="add_supplier" class="btn-quick-action">ADD SUPPLIER</button>
            </form>
        </div>
    <?php } ?>

    <!-- SUPPLIERS TABLE -->
    <div class="card">
        <div class="card-top">
            <h3>ALL SUPPLIERS</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>SUPPLIER NAME</th>
                        <th>PHONE NUMBER</th>
                        <th>ADDRESS</th>
                        <th>CITY</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $rowId = $row['supplier_id'];
                    ?>
                        <tr>
                            <td><?php echo $rowId; ?></td>
                            <td><strong><?php echo $row['supplier_name']; ?></strong></td>
                            <td><?php echo $row['supplier_number']; ?></td>
                            <td><?php echo $row['supplier_address']; ?></td>
                            <td><?php echo $row['supplier_city']; ?></td>
                            <td>
                                <?php if ($row['supplier_status'] == 1) { ?>
                                    <span class="qty-badge">Active</span>
                                <?php } else { ?>
                                    <span class="qty-badge">Inactive</span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="suppliers.php?edit_id=<?php echo $rowId; ?>" class="sup-btn sup-btn-edit">EDIT</a>

                                    <?php if ($row['supplier_status'] == 1) { ?>
                                        <a href="suppliers.php?action=deactivate&id=<?php echo $rowId; ?>" class="sup-btn sup-btn-status">DEACTIVATE</a>
                                    <?php } else { ?>
                                        <a href="suppliers.php?action=activate&id=<?php echo $rowId; ?>" class="sup-btn sup-btn-status">ACTIVATE</a>
                                    <?php } ?>

                                    <a href="suppliers.php?action=delete&id=<?php echo $rowId; ?>" class="sup-btn sup-btn-del" onclick="return confirm('Delete this supplier?');">DELETE</a>
                                </div>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:24px; color:#7a705e;">No suppliers found.</td>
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
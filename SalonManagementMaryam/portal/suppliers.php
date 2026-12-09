
<?php
include("includes/header.php");

$msg = "";

// ADD NEW SUPPLIER
if (isset($_POST['add_supplier'])) {
    $supplier_name = $_POST['supplier_name'];
    $supplier_number = $_POST['supplier_number'];
    $supplier_address = $_POST['supplier_address'];
    $supplier_city = $_POST['supplier_city'];
    $supplier_status = (int) $_POST['supplier_status'];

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

// SUPPLIER ACTIONS
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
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

// FETCH SUPPLIERS
$sql = "SELECT * FROM suppliers ORDER BY supplier_id";
$result = mysqli_query($conn, $sql);

?>

<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <!-- ADD SUPPLIER FORM -->
    <div class="card">
        <div class="card-top">
            <h3>ADD NEW SUPPLIER</h3>
        </div>

        <form method="POST">

            <div class="form-group">
                <label>SUPPLIER NAME</label>
                <input type="text" name="supplier_name"
                    placeholder="e.g. Beauty World Traders"
                    required class="form-control">
            </div>

            <div class="form-group">
                <label>SUPPLIER NUMBER</label>
                <input type="text" name="supplier_number"
                    placeholder="e.g. 03001234567"
                    required class="form-control">
            </div>

            <div class="form-group">
                <label>SUPPLIER ADDRESS</label>
                <input type="text" name="supplier_address"
                    placeholder="e.g. Tariq Road"
                    required class="form-control">
            </div>

            <div class="form-group">
                <label>SUPPLIER CITY</label>
                <input type="text" name="supplier_city"
                    placeholder="e.g. Karachi"
                    required class="form-control">
            </div>

            <div class="form-group mb-2">
                <label>SUPPLIER STATUS</label>
                <select name="supplier_status" class="form-control" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <button type="submit" name="add_supplier" class="btn-quick-action">
                ADD SUPPLIER
            </button>

        </form>
    </div>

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

                                <td>
                                    <strong><?php echo $row['supplier_name']; ?></strong>
                                </td>

                                <td><?php echo $row['supplier_number']; ?></td>

                                <td><?php echo$row['supplier_address']; ?></td>

                                <td><?php echo$row['supplier_city']; ?></td>

                                <td>
                                    <?php if ($row['supplier_status'] == 1) { ?>
                                        <span class="qty-badge">Active</span>
                                    <?php } else { ?>
                                    
                                        <span class="qty-badge">Inactive</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <div class="action-btns">

                                        <?php if ($row['supplier_status'] == 1) { ?>

                                            <a href="suppliers.php?action=deactivate&id=<?php echo $rowId; ?>"
                                                class="btn-gold">
                                                DEACTIVATE
                                            </a>

                                        <?php } else { ?>

                                            <a href="suppliers.php?action=activate&id=<?php echo $rowId; ?>"
                                                class="btn-gold">
                                                ACTIVATE
                                            </a>

                                        <?php } ?>

                                        <a href="suppliers.php?action=delete&id=<?php echo $rowId; ?>"
                                            class="btn-del"
                                            onclick="return confirm('Delete this supplier?');">
                                            DELETE
                                        </a>

                                    </div>
                                </td>

                            </tr>

                    <?php
                        }
                    } else {
                    ?>

                        <tr>
                            <td colspan="7" style="text-align:center; padding:24px; color:#7a705e;">
                                No suppliers found.
                            </td>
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

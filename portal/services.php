<?php
include("includes/header.php");

$msg = "";

// Add new service
if (isset($_POST['add_service'])) {
    $title = $_POST['service_title'];
    $detail = $_POST['service_detail'];
    $price = (float) $_POST['service_price'];
    $status = $_POST['status'];

    if ($title != "" && $price > 0) {
        $sql = "INSERT INTO services (service_title, service_detail, service_price, status)
                VALUES ('$title', '$detail', $price, '$status')";
        if (mysqli_query($conn, $sql)) {
            $msg = "New service added!";
        } else {
            $msg = "Could not add service.";
        }
    } else {
        $msg = "Please enter service name and price.";
    }
}

// Change status or delete service
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action == "toggle_status") {
        mysqli_query($conn, "UPDATE services SET status = IF(status = 'Active', 'Inactive', 'Active') WHERE service_id = $id");
        $msg = "Service status updated!";
    }

    if ($action == "delete") {
        $checkRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE service_id = $id");
        $checkRow = mysqli_fetch_array($checkRes);

        if ((int) $checkRow['total'] > 0) {
            $msg = "This service is used in appointments. Set it to Inactive instead.";
        } else {
            mysqli_query($conn, "DELETE FROM services WHERE service_id = $id");
            $msg = "Service deleted!";
        }
    }
}

// Fetch all services
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id");
?>

<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>ADD NEW SERVICE</h3>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>SERVICE NAME</label>
                <input type="text" name="service_title" placeholder="e.g. Hydra Facial" required class="form-control">
            </div>
            <div class="form-group">
                <label>DESCRIPTION</label>
                <input type="text" name="service_detail" placeholder="e.g. Deep cleansing and hydration treatment" required class="form-control">
            </div>
            <div class="form-group">
                <label>PRICE (RS.)</label>
                <input type="number" name="service_price" placeholder="e.g. 3500" min="1" step="0.01" required class="form-control">
            </div>
            <div class="form-group mb-2">
                <label>STATUS</label>
                <select name="status" class="form-control">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" name="add_service" class="btn-quick-action">ADD SERVICE</button>
        </form>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>ALL SERVICES</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>SERVICE</th>
                        <th>PRICE</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_array($result)) {
                            $serviceId = $row['service_id'];
                            $status = isset($row['status']) ? $row['status'] : 'Active';
                            ?>
                            <tr>
                                <td><?php echo $serviceId; ?></td>
                                <td>
                                    <strong><?php echo $row['service_title']; ?></strong><br>
                                    <small style="color:#7a705e;"><?php echo $row['service_detail']; ?></small>
                                </td>
                                <td>Rs. <?php echo $row['service_price']; ?></td>
                                <td><span class="qty-badge"><?php echo $status; ?></span></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="edit_service.php?id=<?php echo $serviceId; ?>" class="btn-gold">EDIT</a>
                                        <a href="services.php?action=toggle_status&id=<?php echo $serviceId; ?>" class="btn-gold">
                                            <?php echo ($status == 'Active') ? 'DEACTIVATE' : 'ACTIVATE'; ?>
                                        </a>
                                        <a href="services.php?action=delete&id=<?php echo $serviceId; ?>"
                                           class="btn-del"
                                           onclick="return confirm('Delete this service?');">DELETE</a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:24px; color:#7a705e;">No services found.</td>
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
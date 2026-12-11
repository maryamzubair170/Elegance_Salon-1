<?php
include("includes/header.php");

$msg = "";
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$res = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
$service = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_array($res) : null;

if (!$service) {
    echo '<main class="main-content"><div class="msg-box">Service not found.</div></main>';
    include("includes/footer.php");
    exit;
}

if (isset($_POST['update_service'])) {
    $title = $_POST['service_title'];
    $detail = $_POST['service_detail'];
    $price = $_POST['service_price'];
    $status = $_POST['status'];

    if ($title != "" && $price > 0) {
        $sql = "UPDATE services
                SET service_title = '$title', service_detail = '$detail', service_price = $price, status = '$status'
                WHERE service_id = $id";
        if (mysqli_query($conn, $sql)) {
            $msg = "Service updated!";
            $res = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
            $service = mysqli_fetch_array($res);
        } else {
            $msg = "Could not update service.";
        }
    } else {
        $msg = "Please enter service name and price.";
    }
}
?>

<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>EDIT SERVICE</h3>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>SERVICE NAME</label>
                <input type="text" name="service_title" value="<?php echo $service['service_title']; ?>" required class="form-control">
            </div>
            <div class="form-group">
                <label>DESCRIPTION</label>
                <input type="text" name="service_detail" value="<?php echo $service['service_detail']; ?>" required class="form-control">
            </div>
            <div class="form-group">
                <label>PRICE (RS.)</label>
                <input type="number" name="service_price" value="<?php echo $service['service_price']; ?>" min="1" step="0.01" required class="form-control">
            </div>
            <div class="form-group mb-2">
                <label>STATUS</label>
                <select name="status" class="form-control">
                    <option value="Active" <?php echo (($service['status'] ?? 'Active') == 'Active') ? 'selected' : ''; ?>>Active</option>
                    <option value="Inactive" <?php echo (($service['status'] ?? 'Active') == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <div class="action-btns">
                <button type="submit" name="update_service" class="btn-quick-action">UPDATE SERVICE</button>
                <a href="services.php" class="btn-gold">BACK</a>
            </div>
        </form>
    </div>
</main>

<?php
include("includes/footer.php");
?>
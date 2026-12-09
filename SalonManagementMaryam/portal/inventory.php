<?php
include("includes/header.php");

$msg = "";

if (isset($_POST['add_item'])) {
    $item = $_POST['item'];
    $quantity = (int) $_POST['quantity'];
    $price = (int) $_POST['price'];

    if ($item != "") {
        mysqli_query($conn, "INSERT INTO inventory (item, quantity, price) VALUES ('$item', $quantity, $price)");
        $msg = "New inventory item added!";
    }
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action == "add_stock") {
        mysqli_query($conn, "UPDATE inventory SET quantity = quantity + 1 WHERE id = $id");
        $msg = "Stock increased by 1!";
    }
    if ($action == "sub_stock") {
        mysqli_query($conn, "UPDATE inventory SET quantity = quantity - 1 WHERE id = $id AND quantity > 0");
        $msg = "Stock decreased by 1!";
    }
    if ($action == "delete") {
        mysqli_query($conn, "DELETE FROM inventory WHERE id = $id");
        $msg = "Item deleted!";
    }
}

$sql = "SELECT * FROM inventory ORDER BY id";
$result = mysqli_query($conn, $sql);

?>
<main class="main-content">

    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>ADD NEW ITEM</h3>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>ITEM NAME</label>
                <input type="text" name="item" placeholder="e.g. Hair Mask" required class="form-control">
            </div>
            <div class="form-group">
                <label>QUANTITY</label>
                <input type="number" name="quantity" placeholder="e.g. 10" min="0" required class="form-control">
            </div>
            <div class="form-group mb-2">
                <label>PRICE (RS.)</label>
                <input type="number" name="price" placeholder="e.g. 1200" min="0" required class="form-control">
            </div>
            <button type="submit" name="add_item" class="btn-quick-action">ADD ITEM</button>
        </form>
    </div>

    <div class="card">
        <div class="card-top">
            <h3>INVENTORY ITEMS</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ITEM</th>
                        <th>QUANTITY</th>
                        <th>PRICE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $rowId = $row['id'];
                            ?>
                            <tr>
                                <td><?php echo $rowId; ?></td>
                                <td><strong><?php echo $row['item']; ?></strong></td>
                                <td>
                                    <span class="qty-badge"><?php echo $row['quantity']; ?></span>
                                </td>
                                <td>Rs. <?php echo $row['price']; ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="all_inventory.php?action=add_stock&id=<?php echo $rowId; ?>"
                                            class="btn-gold">+1 STOCK</a>
                                        <a href="all_inventory.php?action=sub_stock&id=<?php echo $rowId; ?>"
                                            class="btn-gold">-1 STOCK</a>
                                        <a href="all_inventory.php?action=delete&id=<?php echo $rowId; ?>" class="btn-del"
                                            onclick="return confirm('Delete this item?');">DELETE</a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:24px; color:#7a705e;">No inventory items
                                found.</td>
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
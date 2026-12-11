<?php
include("includes/header.php");

$msg = "";

if (isset($_POST['add_item'])) {
    $item = $_POST['item'];
    $quantity = (int)$_POST['quantity'];
    $price = (int)$_POST['price'];

    if ($item != "") {
        mysqli_query($conn, "INSERT INTO inventory (item, quantity, price) VALUES ('$item', $quantity, $price)");
        $msg = "New inventory item added!";
    }
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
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

<style>
.action-btns {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.stock-btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    transition: 0.2s ease;
}
.btn-plus {
    background-color: #f3ead8;
    color: #5c4624;
    border-color: #d6be8d;
}
.btn-plus:hover {
    background-color: #e6d5b5;
}
.btn-minus {
    background-color: #faf6ee;
    color: #7a705e;
    border-color: #d8ccb8;
}
.btn-minus:hover {
    background-color: #efe7d8;
}
.btn-del-box {
    background-color: #6e473b;
    color: #fff8f0;
    border-color: #5a382e;
}
.btn-del-box:hover {
    background-color: #58372d;
}
</style>

<main class="main-content">
    <?php if ($msg != "") { ?>
        <div class="msg-box"><?php echo $msg; ?></div>
    <?php } ?>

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
                    <?php if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $rowId = $row['id'];
                    ?>
                        <tr>
                            <td><?php echo $rowId; ?></td>
                            <td><strong><?php echo $row['item']; ?></strong></td>
                            <td><span class="qty-badge"><?php echo $row['quantity']; ?></span></td>
                            <td>Rs. <?php echo $row['price']; ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="inventory.php?action=add_stock&id=<?php echo $rowId; ?>" class="stock-btn btn-plus">+1 STOCK</a>
                                    <a href="inventory.php?action=sub_stock&id=<?php echo $rowId; ?>" class="stock-btn btn-minus">-1 STOCK</a>
                                    <a href="inventory.php?action=delete&id=<?php echo $rowId; ?>" class="stock-btn btn-del-box" onclick="return confirm('Delete this item?');">DELETE</a>
                                </div>
                            </td>
                        </tr>
                    <?php }
                    } else { ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:24px; color:#7a705e;">No inventory items found.</td>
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
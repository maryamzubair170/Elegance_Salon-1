<?php
include("includes/header.php");

$msg = "";
$added_items = [];
$grand_total = 0;


$items_res = mysqli_query($conn, "SELECT * FROM inventory ORDER BY item ASC");
$items_list = [];
if ($items_res) {
    while ($row = mysqli_fetch_assoc($items_res)) {
        $items_list[] = $row;
    }
}

if (isset($_POST['add_item'])) {
    $item = mysqli_real_escape_string($conn, $_POST['item']);
    $quantity = (int)$_POST['quantity'];
    $price = (int)$_POST['price'];
    $total_price = $quantity * $price;

    $check = mysqli_query($conn, "SELECT * FROM inventory WHERE item = '$item' LIMIT 1");
    if ($check && mysqli_num_rows($check) > 0) {
        $existing = mysqli_fetch_assoc($check);
        $new_qty = (int)$existing['quantity'] + $quantity;
        $sql = "UPDATE inventory SET quantity = $new_qty, price = $price WHERE item = '$item'";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            $msg = "Item added to purchase order & stock updated!";
            $added_items[] = [
                "item" => $_POST['item'],
                "quantity" => $quantity,
                "price" => $price,
                "total" => $total_price
            ];
        } else {
            $msg = "Failed to update item!";
        }
    } else {
        $sql = "INSERT INTO inventory (item, quantity, price) VALUES ('$item', $quantity, $price)";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            $msg = "New item added to purchase order!";
            $added_items[] = [
                "item" => $_POST['item'],
                "quantity" => $quantity,
                "price" => $price,
                "total" => $total_price
            ];
        } else {
            $msg = "Failed to add item!";
        }
    }
}


$all_inv_res = mysqli_query($conn, "SELECT * FROM inventory ORDER BY item ASC");
?>

<main class="main-content">
    <h1>PURCHASE ORDERS</h1>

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
                <select name="item" id="itemSelect" class="form-control" required onchange="setItemPrice()">
                    <option value="" data-price="">-- Select Item --</option>
                    <?php foreach ($items_list as $it) { ?>
                        <option value="<?php echo $it['item']; ?>" data-price="<?php echo $it['price']; ?>">
                            <?php echo $it['item']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>QUANTITY</label>
                <input type="number" name="quantity" placeholder="e.g. 10" min="1" required class="form-control">
            </div>

            <div class="form-group mb-2">
                <label>PRICE (RS.)</label>
                <input type="number" name="price" id="priceInput" placeholder="e.g. 1200" min="0" required class="form-control">
            </div>

            <button type="submit" name="add_item" class="btn-quick-action">ADD ITEM</button>
        </form>
    </div>

    <?php if (!empty($added_items)) { ?>
        <div class="card">
            <div class="card-top">
                <h3>JUST ADDED IN THIS ORDER</h3>
            </div>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>ITEM</th>
                            <th>QUANTITY</th>
                            <th>UNIT PRICE (RS.)</th>
                            <th>TOTAL PRICE (RS.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($added_items as $ad) { ?>
                            <tr>
                                <td><?php echo $ad['item']; ?></td>
                                <td><?php echo $ad['quantity']; ?></td>
                                <td>Rs. <?php echo $ad['price']; ?></td>
                                <td><strong>Rs. <?php echo $ad['total']; ?></strong></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>PURCHASE ORDER / INVENTORY SUMMARY</h3>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ITEM</th>
                        <th>QUANTITY</th>
                        <th>PRICE (RS.)</th>
                        <th>TOTAL VALUE (RS.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    if ($all_inv_res && mysqli_num_rows($all_inv_res) > 0) {
                        while ($inv = mysqli_fetch_assoc($all_inv_res)) {
                            $line_total = (int)$inv['quantity'] * (int)$inv['price'];
                            $grand_total += $line_total;
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $inv['item']; ?></td>
                            <td><?php echo $inv['quantity']; ?></td>
                            <td>Rs. <?php echo $inv['price']; ?></td>
                            <td><strong>Rs. <?php echo $line_total; ?></strong></td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="5">No items found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">GRAND TOTAL</th>
                        <th>Rs. <?php echo $grand_total; ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</main>

<script>
function setItemPrice() {
    var selectBox = document.getElementById("itemSelect");
    var selectedOption = selectBox.options[selectBox.selectedIndex];
    var price = selectedOption.getAttribute("data-price");
    document.getElementById("priceInput").value = price ? price : "";
}
</script>

<?php
include("includes/footer.php");
?>
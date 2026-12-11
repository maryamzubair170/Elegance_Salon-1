<?php
include("includes/header.php");

$msg = "";

if (isset($_POST['update_client'])) {
    $edit_id = (int)$_POST['client_id'];
    $client_name = $_POST['client_name'];
    $client_phone = $_POST['client_phone'];
    $client_email = $_POST['client_email'];

    $sql = "UPDATE clients SET client_name = '$client_name', client_phone = '$client_phone', client_email = '$client_email' WHERE client_id = $edit_id";
    if (mysqli_query($conn, $sql)) {
        $msg = "Client updated successfully.";
    } else {
        $msg = "Error updating client.";
    }
}

if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM clients WHERE client_id = $del_id");
    $msg = "Client deleted.";
}

$editRow = null;
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $editRes = mysqli_query($conn, "SELECT * FROM clients WHERE client_id = $editId");
    if ($editRes && mysqli_num_rows($editRes) > 0) {
        $editRow = mysqli_fetch_assoc($editRes);
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if ($search != "") {
    $result = mysqli_query($conn, "SELECT * FROM clients WHERE client_name LIKE '%$search%' OR client_phone LIKE '%$search%' OR client_email LIKE '%$search%' ORDER BY client_id");
} else {
    $result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id");
}
?>

<style>
.action-btns {
    display: inline-flex;
    gap: 8px;
}
.act-btn {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    text-decoration: none;
    background-color: #f3ead8;
    color: #5c4624;
    border: 1px solid #d6be8d;
}
.act-del {
    background-color: #6e473b;
    color: #fff8f0;
    border-color: #5a382e;
}
.search-box {
    display: flex;
    gap: 8px;
    margin-bottom: 14px;
}
</style>

<main class="main-content">
    <h1>CLIENTS</h1>

    <?php if ($msg != "") { ?>
        <p><?php echo $msg; ?></p>
    <?php } ?>

    <?php if ($editRow) { ?>
        <div class="card">
            <div class="card-top">
                <h3>EDIT CLIENT</h3>
            </div>
            <form method="POST">
                <input type="hidden" name="client_id" value="<?php echo $editRow['client_id']; ?>">

                <div class="form-group">
                    <label>CLIENT NAME</label>
                    <input type="text" name="client_name" value="<?php echo $editRow['client_name']; ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>PHONE</label>
                    <input type="text" name="client_phone" value="<?php echo $editRow['client_phone']; ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>EMAIL</label>
                    <input type="email" name="client_email" value="<?php echo $editRow['client_email']; ?>" class="form-control">
                </div>

                <button type="submit" name="update_client" class="btn-quick-action">UPDATE CLIENT</button>
                <a href="clients.php" class="act-btn">CANCEL</a>
            </form>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-top">
            <h3>CLIENTS LIST</h3>
        </div>

        <form method="GET" class="search-box">
            <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search client..." class="form-control">
            <button type="submit" class="btn-quick-action">SEARCH</button>
        </form>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NAME</th>
                    <th>PHONE</th>
                    <th>EMAIL</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['client_id']; ?></td>
                        <td><?php echo $row['client_name']; ?></td>
                        <td><?php echo $row['client_phone']; ?></td>
                        <td><?php echo $row['client_email']; ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="clients.php?edit_id=<?php echo $row['client_id']; ?>" class="act-btn">EDIT</a>
                                <a href="clients.php?delete_id=<?php echo $row['client_id']; ?>" class="act-btn act-del" onclick="return confirm('Delete this client?');">DELETE</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<?php
include("includes/footer.php");
?>
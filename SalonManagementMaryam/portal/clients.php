<?php
include("includes/header.php");

$msg = "";

if (isset($_POST['save_client'])) {
    $client_name  = $_POST['client_name'];
    $client_phone = $_POST['client_phone'];
    $client_email = $_POST['client_email'];

    $sql = "INSERT INTO clients (client_name, client_phone, client_email) VALUES ('$client_name', '$client_phone', '$client_email')";
    if (mysqli_query($conn, $sql)) {
        $msg = "Client added successfully.";
    } else {
        $msg = "Error adding client.";
    }
}

$result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id");
?>

<h1>CLIENTS</h1>

<?php if ($msg != "") { ?>
    <p><?php echo $msg; ?></p>
<?php } ?>

<div class="card">
    <div class="card-top">
        <h3>ADD CLIENT</h3>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>CLIENT NAME</label>
            <input type="text" name="client_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>PHONE</label>
            <input type="text" name="client_phone" class="form-control" required>
        </div>

        <div class="form-group">
            <label>EMAIL</label>
            <input type="email" name="client_email" class="form-control">
        </div>

        <button type="submit" name="save_client" class="btn-quick-action">SAVE CLIENT</button>
    </form>
</div>

<div class="card">
    <div class="card-top">
        <h3>CLIENTS LIST</h3>
    </div>

    <table class="table-custom">
        <thead>
            <tr>
                <th>#</th>
                <th>NAME</th>
                <th>PHONE</th>
                <th>EMAIL</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['client_id']; ?></td>
                    <td><?php echo $row['client_name']; ?></td>
                    <td><?php echo $row['client_phone']; ?></td>
                    <td><?php echo $row['client_email']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("includes/footer.php"); ?>
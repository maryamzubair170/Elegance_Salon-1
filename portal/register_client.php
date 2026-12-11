<?php
include("includes/header.php");

$msg = "";
$newClient = null;

if (isset($_POST['save_client'])) {
    $client_name = $_POST['client_name'];
    $client_phone = $_POST['client_phone'];
    $client_email = $_POST['client_email'];

    if ($client_name != "") {
        $sql = "INSERT INTO clients (client_name, client_phone, client_email) VALUES ('$client_name', '$client_phone', '$client_email')";
        if (mysqli_query($conn, $sql)) {
            $msg = "Client registered successfully.";
            $newClient = [
                'name' => $client_name,
                'phone' => $client_phone,
                'email' => $client_email
            ];
        } else {
            $msg = "Error registering client.";
        }
    }
}
?>

<main class="main-content">
    <h1>REGISTER CLIENT</h1>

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

    <?php if ($newClient) { ?>
        <div class="card">
            <div class="card-top">
                <h3>REGISTERED CLIENT DETAILS</h3>
            </div>
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>CLIENT NAME</th>
                        <th>PHONE</th>
                        <th>EMAIL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong><?php echo $newClient['name']; ?></strong></td>
                        <td><?php echo $newClient['phone']; ?></td>
                        <td><?php echo $newClient['email']; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php } ?>
</main>

<?php
include("includes/footer.php");
?>
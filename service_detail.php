<?php
include("includes/header.php");

if (!isset($_GET['id']) || $_GET['id'] == "") {
    echo "<div class='container py-5 text-center'><p>Service ID not found.</p><a href='index.php' class='btn btn-sm btn-primary text-uppercase'>Back to Services</a></div>";
    if (file_exists("includes/footer.php")) {
        include("includes/footer.php");
    }
    exit;
}

$id = (int)$_GET['id'];
$query = "SELECT * FROM services WHERE service_id = $id AND status = 'Active'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<div class='container py-5 text-center'><p>Service not found.</p><a href='index.php' class='btn btn-sm btn-primary text-uppercase'>Back</a></div>";
    if (file_exists("includes/footer.php")) {
        include("includes/footer.php");
    }
    exit;
}

$service = mysqli_fetch_assoc($result);
?>

<div class="container-fluid service py-5">
    <div class="container py-4">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-script text-primary">Service Details</h1>
            <h1 class="mb-5"><?php echo $service['service_title']; ?></h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="service-item p-4 border-bottom border-top border-lg-start border-lg-end wow fadeIn" data-wow-delay="0.2s">
                    <h3 class="mb-3"><?php echo $service['service_title']; ?></h3>
                    <p class="mb-3"><strong>Price: PKR <?php echo $service['service_price']; ?></strong></p>
                    <p class="mb-4"><?php echo $service['service_detail'] ?? $service['service detail'] ?? $service['description'] ?? ''; ?></p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="index.php" class="btn btn-sm btn-primary text-uppercase">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (file_exists("includes/footer.php")) {
    include("includes/footer.php");
}
?>
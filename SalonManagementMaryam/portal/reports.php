<?php
include("includes/header.php");

$labels = [];
$data = [];

$result = mysqli_query($conn, "SELECT s.service_title, COUNT(*) AS total FROM appointments a JOIN services s ON s.service_id = a.service_id GROUP BY s.service_title");

while ($row = mysqli_fetch_assoc($result)) {

 $labels[] = $row['service_title'];
 $data[] = (int)$row['total'];
}

$labels2 = [];
$data2 = [];

$result2 = mysqli_query($conn, "SELECT HOUR(appointment_time) AS hr, COUNT(*) AS total FROM appointments GROUP BY hr ORDER BY hr");

while ($row2 = mysqli_fetch_assoc($result2)) {
    $labels2[] = $row2['hr'] . ":00";
    $data2[] = (int)$row2['total'];
}

?>

    <h2>Popular Services</h2>
    <div style="max-width:800px; height:350px">
    <canvas id="servicesChart"></canvas>


<?php
include("includes/footer.php")
?>




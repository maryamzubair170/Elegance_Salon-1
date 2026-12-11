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

<style>
.salon-report-top {
    background: #ffffff;
    border: 1px solid #e6dcc8;
    border-radius: 12px;
    padding: 18px 22px;
    margin-bottom: 18px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}
.salon-report-top h3 {
    margin: 0 0 4px 0;
    font-size: 20px;
    font-weight: 700;
    color: #2f2416;
}
.salon-report-top p {
    margin: 0;
    font-size: 14px;
    color: #7a705e;
}
.salon-report-card {
    background: #ffffff;
    border: 1px solid #e6dcc8;
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 18px;
}
.salon-report-title {
    margin: 0 0 14px 0;
    padding-bottom: 10px;
    border-bottom: 1px solid #f2ead9;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    color: #2f2416;
}
#popularServicesApexChart {
    min-height: 330px;
}
</style>

<main class="main-content">
    <div class="salon-report-top">
        <div>
            <h3>REPORTS & ANALYTICS</h3>
            <p>Popular salon services based on total appointments.</p>
        </div>
        <span class="qty-badge">ANALYTICS</span>
    </div>

    <div class="salon-report-card">
        <h2 class="salon-report-title">POPULAR SERVICES</h2>
        <div id="popularServicesApexChart"></div>
    </div>
</main>

<script src="assets/libs/apexcharts/apexcharts.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const chartContainer = document.querySelector("#popularServicesApexChart");
    if (!chartContainer || typeof ApexCharts === "undefined") return;

    const serviceNames = <?php echo json_encode($labels); ?>;
    const serviceCounts = <?php echo json_encode($data); ?>;

    const options = {
        series: [{
            name: "Appointments",
            data: serviceCounts
        }],
        chart: {
            type: "bar",
            height: 330,
            toolbar: {
                show: false
            },
            fontFamily: "inherit"
        },
        plotOptions: {
            bar: {
                distributed: true,
                borderRadius: 6,
                columnWidth: "42%"
            }
        },
        colors: ["#5c3d2e", "#7a5238", "#9c6f44", "#c29b52", "#432c1d", "#8e735b"],
        dataLabels: {
            enabled: true,
            style: {
                fontSize: "12px",
                fontWeight: "600",
                colors: ["#2f2416"]
            },
            offsetY: -18
        },
        legend: {
            show: false
        },
        grid: {
            borderColor: "#efe6d5",
            strokeDashArray: 4
        },
        xaxis: {
            categories: serviceNames,
            axisBorder: {
                color: "#e6dcc8"
            },
            axisTicks: {
                color: "#e6dcc8"
            },
            labels: {
                style: {
                    colors: "#2f2416",
                    fontSize: "12px",
                    fontWeight: 500
                }
            }
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                style: {
                    colors: "#5c4624",
                    fontSize: "12px"
                },
                formatter: function (val) {
                    return Math.floor(val);
                }
            }
        },
        tooltip: {
            theme: "light",
            y: {
                formatter: function (val) {
                    return val + " Appointments";
                }
            }
        }
    };

    const chart = new ApexCharts(chartContainer, options);
    chart.render();
});
</script>

<?php
include("includes/footer.php");
?>
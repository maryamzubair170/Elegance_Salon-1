<!-- =====================================================================
     START: Footer Component
     ===================================================================== -->
<footer class="footer-custom">
  <div class="footer-left">
    <span class="footer-logo">
      <i class="bi bi-asterisk"></i> Elegance Salon
    </span>
    <span class="footer-separator">|</span>
    <span class="footer-copy">&copy; <?php echo date("Y"); ?> Elegance Salon. All rights reserved.</span>
  </div>
  <div class="footer-right">
    <span class="footer-link">Salon Management System</span>
  </div>
</footer>
<!-- =====================================================================
     END: Footer Component
     ===================================================================== -->

</div>
<!-- END: Main Content Area -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1"></script>
<script>
const xValues = <?php echo json_encode($labels); ?>;
const yValues = <?php echo json_encode($data); ?>;
const barColors = ["red", "green", "blue", "orange", "brown"];

new Chart("servicesChart", {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{
      label: "Appointments",
      backgroundColor: barColors,
      data: yValues,
      maxBarThickness: 60
    }]
  },
  options: {
    maintainAspectRatio: false,
    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
  }
});
</script>

<!-- Local Third-Party Libraries Script dependencies -->
<script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/libs/apexcharts/apexcharts.min.js"></script>
<script src="assets/libs/flatpickr/flatpickr.min.js"></script>

<!-- Local dashboard interactions controller -->
<script src="assets/js/dashboard.js"></script>
</body>
</html>
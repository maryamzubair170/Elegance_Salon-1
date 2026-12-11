<?php
  include("./protected_route.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Space - Elegance Salon Management</title>

  <!-- SEO Optimization -->
  <meta name="description"
    content="Elegance Salon Admin Dashboard for appointments, staff, inventory, clients, and billing">
  <meta name="author" content="Elegance Salon">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/images/favicon.ico">

  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="assets/libs/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/libs/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/libs/apexcharts/apexcharts.css">
  <link rel="stylesheet" href="assets/libs/flatpickr/flatpickr.min.css">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green navigation
         ========================================== -->
  <div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="index.php" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>ELEGANCE SALON</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">


      <?php
        if($_SESSION['role'] == "admin"){
      ?>
      <!-- Group: Components ADMIN-->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">ADMIN</div>
        <ul class="sidebar-menu-list">

        <li class="sidebar-menu-item">
            <a href="index.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Dashboard</span>
            </a>
          </li>

          
        <li class="sidebar-menu-item">
            <a href="services.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Service Management</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="purchase_order.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Purchase Orders</span>
            </a>
          </li>

           <li class="sidebar-menu-item">
            <a href="feedbacks.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Feedback</span>
            </a>
          </li>

          

          <li class="sidebar-menu-item">
            <a href="users.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Users Management</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="inventory.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Inventory</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="suppliers.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Suppliers</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="staff_Management.php" class="sidebar-menu-link" id="menu-staff" title="Staff Management">
              <i class="bi bi-people-fill"></i>
              <span>Staff Management</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="reports.php" class="sidebar-menu-link" id="menu-appointments" title="Appointments">
              <i class="bi bi-calendar-check"></i>
              <span>Reports & Analytics</span>
            </a>
          </li>
        </ul>
      </div>

      <?php
        }
        else if($_SESSION['role'] == "receptionist"){
      ?>
         <!-- Group: Components RECEPTIONIST -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">RECEPTIONIST</div>
        <ul class="sidebar-menu-list">

         <li class="sidebar-menu-item">
            <a href="index.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Dashboard</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="register_client.php" class="sidebar-menu-link" id="menu-clients" title="Clients">
              <i class="bi bi-person-lines-fill"></i>
              <span>REGISTER CLIENT</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="book_appointments.php" class="sidebar-menu-link" id="menu-appointments" title="Appointments">
              <i class="bi bi-box-seam"></i>
              <span>APPOINMENTS</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="calendar.php" class="sidebar-menu-link" id="menu-appointments" title="Appointments">
              <i class="bi bi-box-seam"></i>
              <span>CALENDAR</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="payments.php" class="sidebar-menu-link" id="menu-payments" title="Payments">
              <i class="bi bi-people-fill"></i>
              <span>PAYMENTS</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="invoices.php" class="sidebar-menu-link" id="menu-appointments" title="Appointments">
              <i class="bi bi-calendar-check"></i>
              <span>INVOICES</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="clients.php" class="sidebar-menu-link" id="menu-clients" title="Clients">
              <i class="bi bi-person-lines-fill"></i>
              <span>CLIENTS</span>
            </a>
          </li>
        </ul>
      </div>
      <?php
        } else {
      ?>
       <!-- Group: Components STYLIST -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">STYLIST</div>
        <ul class="sidebar-menu-list">

         <li class="sidebar-menu-item">
            <a href="index.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>Dashboard</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href=" my_appointments.php" class="sidebar-menu-link" id="menu-inventory" title="MY APPOINTMENTS">
              <i class="bi bi-box-seam"></i>
              <span>My Appointments</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="my_schedule.php" class="sidebar-menu-link" id="menu-inventory" title="Inventory">
              <i class="bi bi-box-seam"></i>
              <span>My Schedule</span>
            </a>
          </li>


          <li class="sidebar-menu-item">
            <a href="completed_services.php" class="sidebar-menu-link" id="menu-staff" title="Staff Management">
              <i class="bi bi-people-fill"></i>
              <span>Completed Services</span>
            </a>
          </li>

          <li class="sidebar-menu-item">
            <a href="commissions.php" class="sidebar-menu-link" id="menu-appointments" title="Appointments">
              <i class="bi bi-calendar-check"></i>
              <span>Commisions</span>
            </a>
          </li>
        </ul>
      </div>
      <?php
      }
      ?>

    </div>
  </div>
  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->


  <!-- ==========================================
         START: Main Content Area
         ========================================== -->
  <div class="main-wrapper">

    <!-- START: Top Navbar Component -->
    <header class="navbar-custom">
      <div class="navbar-left">
        <!-- Desktop sidebar toggle (visible on large screens only) -->
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
          id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
          <i class="bi bi-chevron-bar-left"></i>
        </button>
        <!-- Mobile sidebar toggle -->
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>

        <!-- Quick Actions Dropdown -->
        <div class="dropdown ms-2">
          <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
            id="quick-actions-dropdown">
            <i class="bi bi-plus-lg"></i>
            <span>CREATE</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-quick-action" aria-labelledby="quick-actions-dropdown">
            <li class="dropdown-header">QUICK ACTIONS</li>
            <li><a class="dropdown-item" href="billing.php"><i class="bi bi-file-earmark-plus"></i> NEW INVOICE</a></li>
            <li><a class="dropdown-item" href="clients.php"><i class="bi bi-person-plus"></i> NEW CLIENT</a></li>
            <li><a class="dropdown-item" href="inventory.php"><i class="bi bi-box-seam"></i> NEW PRODUCT</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="appointments.php"><i class="bi bi-calendar-plus"></i> NEW APPOINTMENT</a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Mid navbar: search pill -->
      <div class="navbar-search-wrapper">
        
      </div>

      <!-- Right actions -->
      <div class="navbar-actions">
        <!-- Fullscreen Toggle -->
        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
          <i class="bi bi-arrows-fullscreen"></i>
        </button>
        <div class="dropdown">
          <button class="navbar-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="btn-notifications" data-bs-auto-close="outside">
            <i class="bi bi-bell"></i>
            <span class="navbar-action-badge"></span>
          </button>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0"
            aria-labelledby="btn-notifications">
            <div class="notification-header">
              <h6 class="notification-title">Notifications</h6>
              <button class="btn-clear-all" type="button">Mark all read</button>
            </div>
            <div class="notification-list">
              <!-- Booking Notification -->
              <a href="appointments.php" class="notification-item">
                <div class="notification-icon bg-success text-white">
                  <i class="bi bi-calendar-check"></i>
                </div>
                <div class="notification-content">
                  <p class="notification-text">New booking confirmed: <strong>Bridal Styling</strong></p>
                  <span class="notification-time">2 mins ago</span>
                </div>
                <span class="notification-unread-dot"></span>
              </a>
              <!-- Client Registration Notification -->
              <a href="clients.php" class="notification-item">
                <div class="notification-icon bg-primary text-white">
                  <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="notification-content">
                  <p class="notification-text">New client added: <strong>Ayesha Khan</strong></p>
                  <span class="notification-time">1 hour ago</span>
                </div>
                <span class="notification-unread-dot"></span>
              </a>
              <!-- Low Stock Notification -->
              <a href="inventory.php" class="notification-item">
                <div class="notification-icon bg-warning text-dark">
                  <i class="bi bi-box-seam-fill"></i>
                </div>
                <div class="notification-content">
                  <p class="notification-text">Stock running low: <strong>Keratin Serum</strong></p>
                  <span class="notification-time">3 hours ago</span>
                </div>
              </a>
            </div>
            <a href="appointments.php" class="notification-footer">View All Notifications</a>
          </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">
          <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="profile-dropdown">
            <img src="assets/images/avatar.png" alt="Profile Image" class="navbar-profile-img">
            <span class="navbar-profile-name d-none d-md-inline">  <?php 
            if (isset($_SESSION['fname'])  && isset($_SESSION['lname'])){
              echo $_SESSION['fname'] . " " . $_SESSION['lname'];
            }
            elseif (isset($_SESSION['fname'])){
              echo $_SESSION['fname'];
            }
            else{
              echo "User";
            }
            ?>   </span>
            <i class="bi bi-chevron-down navbar-profile-caret"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
            <li class="dropdown-header">Welcome !</li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> My Account</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-lock"></i> Lock Screen</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i>
                Logout</a></li>
          </ul>
        </div>
      </div>
    </header>
    <!-- END: Top Navbar Component -->

    <!-- START: Page Content Container (closed in footer.php) -->
    <div class="main-content">
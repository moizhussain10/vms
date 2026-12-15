<?php
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit();
}

if (!isset($activePage)) {
  $activePage = "dashboard";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | VaccineCare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

  <div class="d-flex flex-column flex-lg-row">

    <!-- Sidebar -->
    <div class="side">
      <div class="brand">
        <img src="../assets/logo.jpeg" alt="VaccineCare Logo" style="height: 60px; width: auto; border-radius: 8px;">
      </div>
      <div class="role">Admin Panel</div>
      <a href="dashboard.php" class="<?php if ($activePage == "dashboard") {
        echo "on";
      } ?>"><i class="fa-solid fa-house"></i> Dashboard</a>
      <a href="children.php" class="<?php if ($activePage == "children") {
        echo "on";
      } ?>"><i class="fa-solid fa-users"></i> All Children</a>
      <a href="vaccination-dates.php" class="<?php if ($activePage == "vaccination-dates") {
        echo "on";
      } ?>"><i class="fa-solid fa-calendar-days"></i> Vaccination Dates</a>
      <a href="reports.php" class="<?php if ($activePage == "reports") {
        echo "on";
      } ?>"><i class="fa-solid fa-file-lines"></i> Reports</a>
      <a href="vaccines.php" class="<?php if ($activePage == "vaccines") {
        echo "on";
      } ?>"><i class="fa-solid fa-syringe"></i> Vaccine Availability</a>
      <a href="requests.php" class="<?php if ($activePage == "requests") {
        echo "on";
      } ?>"><i class="fa-solid fa-inbox"></i> Parent Requests</a>
      <a href="add-hospital.php" class="<?php if ($activePage == "add-hospital") {
        echo "on";
      } ?>"><i class="fa-solid fa-plus"></i> Add Hospital</a>
      <a href="hospitals.php" class="<?php if ($activePage == "hospitals") {
        echo "on";
      } ?>"><i class="fa-solid fa-hospital"></i> List of Hospitals</a>
      <a href="bookings.php" class="<?php if ($activePage == "bookings") {
        echo "on";
      } ?>"><i class="fa-solid fa-clipboard-list"></i> Booking Details</a>
      <a href="hospital-requests.php" class="<?php if ($activePage == "hospital-request") {
        echo "on";
      } ?>"><i class="fa-solid fa-clipboard-list"></i> Hospital Requests</a>

      <div class="gap"></div>
      <div class="help"><b>Every dose counts</b>Keep every child protected and on schedule.</div>
    </div>

    <!-- Main area -->
    <div class="main flex-grow-1">

      <!-- Top bar -->
      <div class="top">
        <div>
          <h1>Dashboard</h1>
          <small>Monday, 23 November 2026</small>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="dropdown">
            <div class="me d-flex align-items-center gap-2 fw-bold dropdown-toggle" data-bs-toggle="dropdown"
              aria-expanded="false" style="cursor: pointer;">
              <span class="av">AD</span>
              <div>Admin<small>Admin Panel</small></div>
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item text-danger" href="../logout.php"><i
                    class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
            </ul>
          </div>
        </div>
      </div>


      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
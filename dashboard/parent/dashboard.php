<?php

include("../Parent-Includes/header.php");

$parent_id = $_SESSION['parent_id'];
$parent_name = $_SESSION['name'];

// 1. My children
$children_q = mysqli_query($conn, "SELECT * FROM children WHERE parent_id = '$parent_id'");
$total_children = mysqli_num_rows($children_q);

// 2. Upcoming vaccines (Pending ya Approved)
$upcoming_q = mysqli_query($conn, "SELECT * FROM bookings WHERE parent_name = '$parent_name' AND (status = 'Pending' OR status = 'Approved')");
$upcoming_count = mysqli_num_rows($upcoming_q);

// 3. Vaccines taken
$taken_q = mysqli_query($conn, "SELECT * FROM bookings WHERE parent_name = '$parent_name' AND status = 'Vaccinated'");
$taken_count = mysqli_num_rows($taken_q);

// 4. Pending requests
$pending_q = mysqli_query($conn, "SELECT * FROM bookings WHERE parent_name = '$parent_name' AND status = 'Pending'");
$pending_count = mysqli_num_rows($pending_q);

?>

<!-- Page content -->
<div class="wrap">

  <div class="hero">
    <div>
      <h2>Hello <?php echo $parent_name; ?>, Wellcome Back</h2>
      <a class="btn" href="book-hospital.php">Book hospital</a>
    </div>
    <i class="fa-solid fa-shield-heart hero-icon"></i>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
      <div class="stat">
        <span class="ic "><i class="fa-solid fa-heart"></i></span>
        <div><span>My children</span><b><?php echo $total_children; ?></b></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="stat">
        <span class="ic c2"><i class="fa-solid fa-calendar-days"></i></span>
        <div><span>Upcoming vaccines</span><b><?php echo $upcoming_count; ?></b></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="stat">
        <span class="ic c4"><i class="fa-solid fa-syringe"></i></span>
        <div><span>Vaccines taken</span><b><?php echo $taken_count; ?></b></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="stat">
        <span class="ic c3"><i class="fa-solid fa-inbox"></i></span>
        <div><span>Pending requests</span><b><?php echo $pending_count; ?></b></div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">
            Vaccination schedule:
          </h5>
          <ul class="tl">
            <?php
              $schedule = mysqli_query($conn, "SELECT * FROM bookings WHERE parent_name = '$parent_name'");
              while ($b = mysqli_fetch_assoc($schedule)) {
            ?>
              <li>
                <b><?php echo $b['vaccine_name']; ?></b>
                <small><?php echo $b['date']; ?> - <?php echo $b['status']; ?> (<?php echo $b['child_name']; ?>)</small>
              </li>
            <?php
              }
            ?>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title">Immunisation progress</h5>
          <?php
            $prog_children_q = mysqli_query($conn, "SELECT * FROM children WHERE parent_id = '$parent_id'");
            while ($child = mysqli_fetch_assoc($prog_children_q)) {
              $cname = $child['child_name'];

              $all_q = mysqli_query($conn, "SELECT * FROM bookings WHERE parent_name = '$parent_name' AND child_name = '$cname'");
              $all_b = mysqli_num_rows($all_q);

              $done_q = mysqli_query($conn, "SELECT * FROM bookings WHERE parent_name = '$parent_name' AND child_name = '$cname' AND status = 'Vaccinated'");
              $done_b = mysqli_num_rows($done_q);

              $percent = 0;
              if ($all_b > 0) {
                $percent = ($done_b / $all_b) * 100;
              }
          ?>
            <small><?php echo $cname; ?> (<?php echo $percent; ?>%)</small>
            <div class="progress mb-2">
              <div class="progress-bar" style="width: <?php echo $percent; ?>%"></div>
            </div>
          <?php
            }
          ?>
        </div>
      </div>
      <div class="notice"><i class="fa-regular fa-bell"></i><span>Reminder: carry the child's vaccination card to the
          hospital.</span></div>
    </div>
  </div>

</div>
</div>
</div>

</body>

</html>
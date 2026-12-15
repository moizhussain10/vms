<?php
include("../config/db.php");
$hospial_name = $_SESSION["hospital_name"];
if (isset($_POST['update_status'])) {
  $bid = $_POST['booking_id'];
  $bstatus = $_POST['status'];
  mysqli_query($conn, "UPDATE bookings SET status = '$bstatus' WHERE id = '$bid'");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Appointments | VaccineCare</title>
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
      <div class="role">Hospital Panel</div>
      <a href="dashboard.php" class="on"><i class="fa-solid fa-clipboard-list"></i> Dashboard</a>
      <a href="stock.php"><i class="fa-solid fa-boxes-stacked"></i> Vaccine Stock</a>
      <a href="requests.php"><i class="fa-solid fa-boxes-stacked"></i>Requests</a>

      <div class="gap"></div>
      <div class="help"><b>Every dose counts</b>Keep every child protected and on schedule.</div>
      <a class="out" href="../index.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
    <!-- Main area -->
    <div class="main flex-grow-1">

      <!-- Top bar -->
      <div class="top">
        <div>
          <h1>Appointments</h1>
          <small>Monday, 23 November 2026</small>
        </div>
        <div class="d-flex align-items-center gap-3">
          <label class="sbox"><i class="fa-solid fa-magnifying-glass"></i><input placeholder="Search..."></label>
          <span class="bell"><i class="fa-regular fa-bell"></i></span>
          <div class="me d-flex align-items-center gap-2 fw-bold">
            <span class="av">CC</span>
            <div><?php echo $_SESSION['hospital_name'] ?><small>Hospital Panel</small></div>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <div class="wrap">

        <div class="hero">
          <div>
            <h2>6 appointments scheduled today</h2>
            <p>Update each child's status once the vaccine has been given.</p>

          </div>
          <i class="fa-solid fa-shield-heart hero-icon"></i>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="stat">
              <span class="ic "><i class="fa-solid fa-calendar-days"></i></span>
              <div><span>Appointments today</span><b>6</b></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat">
              <span class="ic c4"><i class="fa-solid fa-syringe"></i></span>
              <div><span>Vaccinated</span><b>112</b></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat">
              <span class="ic c3"><i class="fa-solid fa-clipboard-list"></i></span>
              <div><span>Not vaccinated</span><b>9</b></div>
            </div>
          </div>
        </div>

        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Update vaccine status</h5>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>Child</th>
                    <th>Parent</th>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Update</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $hname = $_SESSION['hospital_name'];
                  $selectbooking = "SELECT * FROM bookings WHERE hospital_name = '$hname' AND status = 'Approved'";
                  $result = mysqli_query($conn, $selectbooking);
                  while ($booking = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                      <td><?php echo $booking['child_name'] ?></td>
                      <td><?php echo $booking['parent_name'] ?></td>
                      <td><?php echo $booking['vaccine_name'] ?></td>
                      <td><?php echo $booking['date'] ?></td>
                      <td><span class="badge b-warn"><?php echo $booking['status'] ?></span></td>
                      <td>
                        <form method="post" class="d-flex gap-1">
                          <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                          <select name="status" class="form-select form-select-sm w-auto">
                            <option>Vaccinated</option>
                            <option>Not vaccinated</option>
                          </select>
                          <button type="submit" name="update_status" class="btn btn-sm btn-primary">Save</button>
                        </form>
                      </td>
                    </tr>
                    <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

</body>

</html>
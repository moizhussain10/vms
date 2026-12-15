<?php
include("../config/db.php");

$hospital_name = $_SESSION["hospital_name"];

if (isset($_POST['approve_btn'])) {
  $bid = $_POST['booking_id'];
  mysqli_query($conn, "UPDATE bookings SET status = 'Approved' WHERE id = '$bid'");
}

if (isset($_POST['reject_btn'])) {
  $bid = $_POST['booking_id'];
  mysqli_query($conn, "UPDATE bookings SET status = 'Rejected' WHERE id = '$bid'");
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
      <a href="dashboard.php"><i class="fa-solid fa-clipboard-list"></i> Dashboard</a>
      <a href="stock.php"><i class="fa-solid fa-boxes-stacked"></i> Vaccine Stock</a>
      <a href="requests.php" class="on"><i class="fa-solid fa-boxes-stacked"></i>Requests</a>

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

        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Appointment requests from parents</h5>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>Parent</th>
                    <th>Child</th>
                    <th>Vaccine</th>
                    <th>Hospital</th>
                    <th>Preferred date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $req_query = "SELECT * FROM bookings WHERE hospital_name = '$hospital_name' AND status = 'Pending'";
                  $req_result = mysqli_query($conn, $req_query);

                  while ($req = mysqli_fetch_assoc($req_result)) {
                    ?>
                    <tr>
                      <td><?php echo $req['parent_name']; ?></td>
                      <td><?php echo $req['child_name']; ?></td>
                      <td><?php echo $req['vaccine_name']; ?></td>
                      <td><?php echo $req['hospital_name']; ?></td>
                      <td><?php echo $req['date']; ?></td>
                      <td><span class="badge b-warn"><?php echo $req['status']; ?></span></td>
                      <td>
                        <form method="post" class="d-flex gap-1">
                          <input type="hidden" name="booking_id" value="<?php echo $req['id']; ?>">
                          <button type="submit" name="approve_btn" class="btn btn-sm btn-success">Approve</button>
                          <button type="submit" name="reject_btn" class="btn btn-sm btn-danger">Reject</button>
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
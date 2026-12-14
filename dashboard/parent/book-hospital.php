<?php
include("../Parent-Includes/header.php");
if (isset($_POST["search"])) {
  extract($_POST);

  $select_query = "SELECT * FROM hospitals WHERE hospital_name LIKE '%$hospitalname%'";
  $allhospitals = mysqli_query($conn, $select_query);
} else {
  $select_query = "SELECT * FROM hospitals";
  $allhospitals = mysqli_query($conn, $select_query);
}

if (isset($_POST["booking"])) {
  extract($_POST);
  $parent_name = $_SESSION['name'];

  $insert_booking = "INSERT INTO bookings (parent_name, child_name, vaccine_name, hospital_name, date, status)
                     VALUES ('$parent_name', '$Bchild', '$Bvaccine', '$Bhospital', '$Bdate', 'Pending')";

  $run = mysqli_query($conn, $insert_booking);

  if ($run) {
    echo "<script>alert('Booking request sent successfully');</script>";
  } else {
    echo "<script>alert('Booking failed');</script>";
  }
}
?>

<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Search hospitals</h5>
      <form method="post">
        <div class="row g-3 mb-3">
          <div class="col-md-12">
            <label class="form-label">Hospital </label>
            <input type="text" class="form-control" name="hospitalname">
          </div>
        </div>
        <button type="submit" class="btn btn-primary" name="search">Search</button>
        <a href="book-hospital.php" class="btn btn-primary">Reset</a>
      </form>
    </div>
  </div>

  <div class="row g-4">

    <?php
    while ($row = mysqli_fetch_array($allhospitals)) {
      $hid = $row['id'];
      ?>
      <div class="col-md-6">
        <form method="post">
          <div class="card">
            <div class="card-body">
              <h5><?php echo $row["hospital_name"] ?></h5>
              <p class="text-secondary"><?php echo $row["address"] ?><br></p>
              <span class="badge b-ok">Vaccine available</span>
              <div class="row g-2 mt-2">
                <div class="col-6">
                  <label class="form-label">Child</label>
                  <select class="form-select" name="Bchild" required>
                    <?php
                    $selectchild = "SELECT * FROM children where parent_id = $_SESSION[parent_id]";
                    $allchilds = mysqli_query($conn, $selectchild);
                    while ($result = mysqli_fetch_array($allchilds)) {
                      ?>
                      <option><?php echo $result['child_name'] ?></option>
                      <?php
                    }
                    ?>
                  </select>
                </div>
                <div class="col-6">
                  <label class="form-label">Date</label>
                  <input type="date" class="form-control" name="Bdate" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-6">
                  <label class="form-label">Vaccine</label>
                  <select class="form-select" name="Bvaccine" required>
                    <?php
                    $selectvaccines = "SELECT * FROM vaccines WHERE hospital_id = '$hid' AND quantity_doses > 0";
                    $allvaccines = mysqli_query($conn, $selectvaccines);
                    while ($result = mysqli_fetch_array($allvaccines)) {
                      ?>
                      <option><?php echo $result['vaccine_name'] ?></option>
                      <?php
                    }
                    ?>
                  </select>
                </div>
                <input type="hidden" name="Bhospital" value="<?php echo $row["hospital_name"]; ?>">
              </div>
              <button type="submit" class="btn btn-primary mt-3" name="booking">Request booking</button>
            </div>
          </div>
        </form>
      </div>
      <?php
    }
    ?>

  </div>

</div>
</div>
</div>

</body>

</html>
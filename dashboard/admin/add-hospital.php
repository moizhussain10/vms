<?php
include("../Admin-Includes/header.php");

if (isset($_POST['save_hospital'])) {
  $hospital_name = $_POST['hospital_name'];
  $email = $_POST['email'];
  $password = sha1($_POST['password']);
  $address = $_POST['address'];
  $location_link = $_POST['location_link'];

  $query = "INSERT INTO hospitals (hospital_name, address, location_link, email, password)
            VALUES ('$hospital_name', '$address', '$location_link', '$email', '$password')";

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Hospital added successfully.');</script>";
  } else {
    echo "<script>alert('Error adding hospital.');</script>";
  }
}
?>

<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Hospital details</h5>
      <form method="post">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label">Hospital name</label>
            <input type="text" name="hospital_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Location (map link)</label>
            <input type="text" name="location_link" class="form-control" required>
          </div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-12">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        <button type="submit" name="save_hospital" class="btn btn-primary">Save hospital</button>
        <a href="hospitals.php" class="btn btn-outline-primary">Cancel</a>
      </form>
    </div>
  </div>

</div>
</div>
</div>

</body>

</html>
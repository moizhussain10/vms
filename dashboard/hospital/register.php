<?php
include("../config/db.php");

if (isset($_POST['register_hospital'])) {
  $hospital_name = $_POST['hospital_name'];
  $email = $_POST['email'];
  $password = sha1($_POST['password']);
  $address = $_POST['address'];
  $location_link = $_POST['location_link'];

  $query = "INSERT INTO hospitals (hospital_name, address, location_link, email, password, status)
            VALUES ('$hospital_name', '$address', '$location_link', '$email', '$password', 'Pending')";

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Registration submitted. Admin approval ke baad login kar sakenge.'); window.location='hospital-login.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error submitting registration.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hospital Register | VaccineCare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card mx-auto" style="max-width: 600px;">
      <div class="card-body">
        <h4 class="card-title mb-3">Hospital Registration</h4>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Hospital name</label>
            <input type="text" name="hospital_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Location (map link)</label>
            <input type="text" name="location_link" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
          </div>
          <button type="submit" name="register_hospital" class="btn btn-primary">Register</button>
          <a href="hospital-login.php" class="btn btn-outline-secondary">Back to Login</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
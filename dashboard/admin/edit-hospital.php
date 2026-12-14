<?php
include("../Admin-Includes/header.php");

$id = $_GET['id'];
$get_data = mysqli_query($conn, "SELECT * FROM hospitals WHERE id = '$id'");
$hospital = mysqli_fetch_assoc($get_data);

if (isset($_POST['update_hospital'])) {
  extract($_POST);

  $update_query = "UPDATE hospitals SET
                      hospital_name = '$hospital_name',
                      address = '$address',
                      location_link = '$location_link',
                      email = '$email'
                    WHERE id = '$id'";

  $run = mysqli_query($conn, $update_query);

  if ($run) {
    echo "<script>alert('Hospital updated successfully'); window.location='hospitals.php';</script>";
  } else {
    echo "<script>alert('Update failed');</script>";
  }
}
?>

<!-- Page content -->
<div class="wrap">
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3">Update Hospital</h5>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Hospital Name</label>
          <input type="text" name="hospital_name" class="form-control" value="<?php echo $hospital['hospital_name']; ?>"
            required>
        </div>
        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control" value="<?php echo $hospital['address']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Location Link</label>
          <input type="text" name="location_link" class="form-control"
            value="<?php echo $hospital['location_link']; ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo $hospital['email']; ?>" required>
        </div>
        <button type="submit" name="update_hospital" class="btn btn-primary">Save Changes</button>
        <a href="hospitals.php" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</div>

</div>
</div>

</body>

</html>
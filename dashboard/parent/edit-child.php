<?php
include("../Parent-Includes/header.php");

$parent_id = $_SESSION['parent_id'];
$child_id = isset($_GET['id']) ? $_GET['id'] : 0;

$select_query = "SELECT * FROM children WHERE id = '$child_id' AND parent_id = '$parent_id'";
$result = mysqli_query($conn, $select_query);
$child = mysqli_fetch_assoc($result);

if (!$child) {
  echo "<script>alert('Child record not found.'); window.location='children.php';</script>";
  exit();
}

if (isset($_POST['update_child'])) {
  extract($_POST);

  $update_query = "UPDATE children SET
                    child_name = '$child_name',
                    date_of_birth = '$date_of_birth',
                    gender = '$gender',
                    blood_group = '$blood_group',
                    weight_kg = '$weight_kg',
                    notes_allergies = '$notes_allergies'
                   WHERE id = '$child_id' AND parent_id = '$parent_id'";

  if (mysqli_query($conn, $update_query)) {
    echo "<script>alert('Child details updated successfully'); window.location='child-details.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error updating child details');</script>";
  }
}
?>

<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Edit child details</h5>
      <form method="post">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label">Child name</label>
            <input type="text" class="form-control" name="child_name" value="<?php echo $child['child_name']; ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Date of birth</label>
            <input type="date" class="form-control" name="date_of_birth" value="<?php echo $child['date_of_birth']; ?>" max="<?php echo date('Y-m-d'); ?>" required>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label">Gender</label>
            <select class="form-select" name="gender" required>
              <option value="Male" <?php if ($child['gender'] == 'Male') echo 'selected'; ?>>Male</option>
              <option value="Female" <?php if ($child['gender'] == 'Female') echo 'selected'; ?>>Female</option>
              <option value="Other" <?php if ($child['gender'] == 'Other') echo 'selected'; ?>>Other</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Blood group</label>
            <input type="text" class="form-control" name="blood_group" value="<?php echo $child['blood_group']; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Weight (kg)</label>
            <input type="number" step="0.01" class="form-control" name="weight_kg" value="<?php echo $child['weight_kg']; ?>">
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-12">
            <label class="form-label">Notes / Allergies</label>
            <textarea class="form-control" name="notes_allergies" rows="3"><?php echo $child['notes_allergies']; ?></textarea>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" name="update_child">Update child</button>
        <a href="child-details.php" class="btn btn-outline-primary">Cancel</a>
      </form>
    </div>
  </div>

</div>
</div>
</div>

</body>

</html>
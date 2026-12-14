<?php
include("../Admin-Includes/header.php");

$child = null;
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $q = mysqli_query($conn, "SELECT * FROM children WHERE id = '$id'");
  if ($q) {
    $child = mysqli_fetch_assoc($q);
  }
  $parentid = $child['parent_id'];
  $parentname = mysqli_query($conn, "SELECT * FROM parents WHERE id = '$parentid'");
  if ($parentname) {
    $parent = mysqli_fetch_assoc($parentname);
  }
}
?>

<!-- Page content -->
<div class="wrap">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-0">Child Profile Details</h4>
      <small class="text-secondary">Complete information and vaccination record</small>
    </div>
    <a href="children.php" class="btn btn-outline-primary">Back to list</a>
  </div>

  <?php
  if ($child) {
    ?>
    <div class="row g-4">
      <!-- Child & Parent Info Card -->
      <div class="col-lg-5">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title mb-3">Basic Information</h5>
            <table class="table table-borderless mb-0">
              <tr>
                <th class="ps-0 text-secondary">Child Name</th>
                <td class="pe-0 fw-semibold"><?php echo $child['child_name']; ?></td>
              </tr>
              <tr>
                <th class="ps-0 text-secondary">Date of Birth</th>
                <td class="pe-0"><?php echo $child['date_of_birth']; ?></td>
              </tr>
              <tr>
                <th class="ps-0 text-secondary">Gender</th>
                <td class="pe-0"><?php echo $child['gender']; ?></td>
              </tr>
              <tr>
                <th class="ps-0 text-secondary">Parent Name</th>
                <td class="pe-0"><?php echo $parent['full_name']; ?></td>
              </tr>
              <tr>
                <th class="ps-0 text-secondary">Contact</th>
                <td class="pe-0"><?php echo $parent['phone']; ?></td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <!-- Vaccination History Card -->
      <div class="col-lg-7">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title mb-3">Vaccination History</h5>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>Vaccine</th>
                    <th>Hospital</th>
                    <th>Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $cname = $child['child_name'];
                  $bookings_q = mysqli_query($conn, "SELECT * FROM bookings WHERE child_name = '$cname'");
                  if ($bookings_q && mysqli_num_rows($bookings_q) > 0) {
                    while ($b = mysqli_fetch_assoc($bookings_q)) {
                      ?>
                      <tr>
                        <td><?php echo $b['vaccine_name']; ?></td>
                        <td><?php echo $b['hospital_name']; ?></td>
                        <td><?php echo $b['date']; ?></td>
                        <td><span class="badge b-warn"><?php echo $b['status']; ?></span></td>
                      </tr>
                      <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="4" class="text-center text-secondary">No vaccination records found.</td>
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
    <?php
  } else {
    ?>
    <div class="card">
      <div class="card-body text-center py-5">
        <h5 class="mb-2">Child record not found</h5>
        <p class="text-secondary mb-3">Please select a valid child from the profiles list.</p>
        <a href="children.php" class="btn btn-primary">Go back</a>
      </div>
    </div>
    <?php
  }
  ?>

</div>
</div>
</div>

</body>

</html>
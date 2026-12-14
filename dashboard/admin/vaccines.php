<?php
include("../Admin-Includes/header.php");

if (isset($_POST['save_status'])) {
  $vaccine_id = $_POST['vaccine_id'];
  $new_status = $_POST['new_status'];
  $doses = (int)$_POST['quantity_doses'];

  if ($new_status == 'available' && $doses <= 0) {
    echo "<script>alert('Available karne ke liye quantity 1 ya us se zyada likho.'); window.location='vaccines.php';</script>";
    exit();
  }

  if ($doses < 0) {
    $doses = 0;
  }

  $update_query = "UPDATE vaccines SET vaccine_status = '$new_status', quantity_doses = '$doses' WHERE id = '$vaccine_id'";
  if (mysqli_query($conn, $update_query)) {
    echo "<script>alert('Updated successfully.'); window.location='vaccines.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error updating record.');</script>";
  }
}

$query = "SELECT vaccines.*, hospitals.hospital_name
          FROM vaccines
          LEFT JOIN hospitals ON vaccines.hospital_id = hospitals.id
          ORDER BY vaccines.id DESC";
$result = mysqli_query($conn, $query);

$ages = [
  "Polio (OPV)" => "0 - 5 years",
  "Measles" => "9 - 15 months",
  "Hepatitis B" => "At birth",
  "BCG" => "At birth",
  "Typhoid" => "9 months+"
];

$rows = [];
while ($r = mysqli_fetch_assoc($result)) {
  $rows[] = $r;
}
?>

<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">List of vaccines</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Vaccine</th>
              <th>Recommended age</th>
              <th>Hospital</th>
              <th>Doses</th>
              <th>Availability</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row) {
              $v_name = $row['vaccine_name'];
              $age = isset($ages[$v_name]) ? $ages[$v_name] : "As scheduled";
              $doses = (int)$row['quantity_doses'];
              $is_available = ($row['vaccine_status'] == 'available' && $doses > 0);
              $modal_id = "vaccineModal" . $row['id'];
            ?>
              <tr>
                <td><?php echo $v_name; ?></td>
                <td><?php echo $age; ?></td>
                <td><?php echo $row['hospital_name'] ? $row['hospital_name'] : 'N/A'; ?></td>
                <td><?php echo $doses; ?></td>
                <td>
                  <?php if ($is_available) { ?>
                    <span class="badge b-ok">Available</span>
                  <?php } else { ?>
                    <span class="badge b-bad">Unavailable</span>
                  <?php } ?>
                </td>
                <td>
                  <?php if (!$is_available) { ?>
                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#<?php echo $modal_id; ?>">
                      Mark Available
                    </button>
                  <?php } else { ?>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#<?php echo $modal_id; ?>">
                      Mark Unavailable
                    </button>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <?php foreach ($rows as $row) {
    $v_name = $row['vaccine_name'];
    $doses = (int)$row['quantity_doses'];
    $is_available = ($row['vaccine_status'] == 'available' && $doses > 0);
    $modal_id = "vaccineModal" . $row['id'];
  ?>
    <div class="modal fade" id="<?php echo $modal_id; ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form method="post" class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><?php echo $v_name; ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="vaccine_id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="new_status" value="<?php echo !$is_available ? 'available' : 'unavailable'; ?>">

            <div class="mb-3">
              <label class="form-label">Quantity (Doses)</label>
              <input type="number" class="form-control" name="quantity_doses" min="0" value="<?php echo !$is_available ? ($doses > 0 ? $doses : 1) : 0; ?>" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="save_status" class="btn btn-primary">Done</button>
          </div>
        </form>
      </div>
    </div>
  <?php } ?>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
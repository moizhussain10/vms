<?php
include("../Admin-Includes/header.php");

if (isset($_POST['update_status'])) {
  $booking_id = $_POST['booking_id'];
  $new_status = $_POST['new_status'];

  $update_query = "UPDATE bookings SET status = '$new_status' WHERE id = '$booking_id'";
  if (mysqli_query($conn, $update_query)) {
    echo "<script>alert('Appointment $new_status'); window.location='requests.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error updating status');</script>";
  }
}

$query = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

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
            <?php while ($row = mysqli_fetch_assoc($result)) {
              $status = $row['status'];
            ?>
              <tr>
                <td><?php echo $row['parent_name']; ?></td>
                <td><?php echo $row['child_name']; ?></td>
                <td><?php echo $row['vaccine_name']; ?></td>
                <td><?php echo $row['hospital_name']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td>
                  <?php if ($status == 'Approved') { ?>
                    <span class="badge b-ok">Approved</span>
                  <?php } elseif ($status == 'Rejected') { ?>
                    <span class="badge b-bad">Rejected</span>
                  <?php } else { ?>
                    <span class="badge b-warn">Pending</span>
                  <?php } ?>
                </td>
                <td>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="new_status" value="Approved">
                    <button type="submit" name="update_status" class="btn btn-sm btn-success">Approve</button>
                  </form>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="new_status" value="Rejected">
                    <button type="submit" name="update_status" class="btn btn-sm btn-danger">Reject</button>
                  </form>
                </td>
              </tr>
            <?php } ?>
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
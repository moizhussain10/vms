<?php
include("../Admin-Includes/header.php");
?>

<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Vaccination bookings made by parents</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Booking ID</th>
              <th>Parent</th>
              <th>Child</th>
              <th>Hospital</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tbody>
                <?php
                  $query = "SELECT * FROM bookings";
                  $result = mysqli_query($conn, $query);

                  while ($row = mysqli_fetch_assoc($result)) {
                ?>
                  <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['parent_name']; ?></td>
                    <td><?php echo $row['child_name']; ?></td>
                    <td><?php echo $row['hospital_name']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    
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
<?php
include("../Parent-Includes/header.php");
?>

<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Upcoming vaccinations</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Child</th>
              <th>Vaccine</th>
              <th>Vaccination date</th>
              <th>Hospital</th>
              <th>status</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $parent_name = $_SESSION['name'];
              $query = "SELECT * FROM bookings WHERE parent_name = '$parent_name' AND status = 'Pending'";
              $result = mysqli_query($conn, $query);

              while ($row = mysqli_fetch_assoc($result)) {
            ?>
              <tr>
                <td><?php echo $row['child_name']; ?></td>
                <td><?php echo $row['vaccine_name']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['hospital_name']; ?></td>
                <td><span class="badge b-warn"><?php echo $row['status']; ?></span></td>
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
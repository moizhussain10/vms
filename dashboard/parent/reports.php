<?php
include("../Parent-Includes/header.php");
?>
<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Vaccinations taken</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Child</th>
              <th>Vaccine</th>
              <th>Date</th>
              <th>Hospital</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $name = $_SESSION["name"];

            $select_child = "SELECT * from bookings where parent_name = '$name' AND status = 'Vaccinated'";
            $result = mysqli_query($conn, $select_child);
            while ($row = mysqli_fetch_assoc($result)) {
              ?>
              <tr>
                <td><?php echo $row['child_name'] ?></td>
                <td><?php echo $row['parent_name'] ?></td>
                <td><?php echo $row['vaccine_name'] ?></td>
                <td><?php echo $row['date'] ?></td>
                <td><span class="badge b-warn"><?php echo $row['status'] ?></span></td>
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
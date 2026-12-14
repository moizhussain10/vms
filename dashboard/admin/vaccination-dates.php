<?php
include("../Admin-Includes/header.php");
?>
<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Upcoming vaccination dates for all children</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>id</th>
              <th>parent_name</th>
              <th>child_name</th>
              <th>vaccine_name</th>
              <th>hospital_name</th>
              <th>date</th>
              <th>status</th>
            </tr>
          </thead>
          <tbody>
            <?php
             $select_query = "SELECT * FROM bookings";
            $result = mysqli_query($conn, $select_query);

            while($fetch = mysqli_fetch_array($result)){
            ?>
            <tr>
              <td><?php echo $fetch['id']; ?></td>
              <td><?php echo $fetch['parent_name']; ?></td>
              <td><?php echo $fetch['child_name']; ?></td>
              <td><?php echo $fetch['vaccine_name']; ?></td>
              <td><?php echo $fetch['hospital_name']; ?></td>
              <td><?php echo $fetch['date']; ?></td>
              <td><?php echo $fetch['status']; ?></td>
            </tr>
            <?php }?>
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
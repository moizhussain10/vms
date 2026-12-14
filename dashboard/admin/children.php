<?php
include("../Admin-Includes/header.php");
?>

<!-- Page content -->
<div class="wrap">

  <div class="card mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title mb-0">Child profiles</h5><input class="form-control w-auto" placeholder="Search by name or parent">
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Child name</th>
              <th>Date of birth</th>
              <th>Gender</th>
              <th>Parent</th>
              <th>Contact</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $select_query = "SELECT * FROM children";
            $result = mysqli_query($conn, $select_query);

            while($row = mysqli_fetch_array($result)){

            
            ?>
            <tr>
              <td><?php echo $row["id"]?></td>
              <td><?php echo $row["child_name"]?></td>
              <td><?php echo $row["date_of_birth"]?></td>
              <td><?php echo $row["gender"]?></td>
              <td><?php echo $row["blood_group"]?></td>
              <td><?php echo $row["weight_kg"]?></td>
              <td><?php echo $row["notes_allergies"]?></td>
              <td><?php echo $row["created_at"]?></td>
              <td><a class="btn btn-sm btn-primary" href="view_child.php?id=<?php echo $row['id']; ?>">View</a></td>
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
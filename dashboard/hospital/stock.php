<?php
include("../config/db.php");

if (isset($_POST["addstock"])) {
  extract($_POST);
  $hospital_id = $_SESSION["hospital_id"];

  $insert_vaccines = "INSERT INTO vaccines (hospital_id, vaccine_name, quantity_doses, date_received) 
    VALUES('$hospital_id', '$Vname', '$Vquantity', '$Vdate')";
  $result = mysqli_query($conn, $insert_vaccines);
  if ($result) {
    echo "<script>
        alert('vaccine added Sucsessfully')
      </script>";
  } else {
    echo "<script>
        alert('error')
      </script>";
  }
}

if (isset($_POST["updatestock"])) {
  extract($_POST);
  $hospital_id = $_SESSION["hospital_id"];

  $update_q = "UPDATE vaccines SET
                vaccine_name = '$Vname',
                quantity_doses = '$Vquantity',
                date_received = '$Vdate'
              WHERE id = '$edit_id' AND hospital_id = '$hospital_id'";

  $run = mysqli_query($conn, $update_q);
  if ($run) {
    echo "<script>
        alert('Stock updated successfully');
        window.location='stock.php';
      </script>";
  } else {
    echo "<script>
        alert('Update failed');
      </script>";
  }
}

$edit_data = null;
if (isset($_GET["edit_id"])) {
  $eid = $_GET["edit_id"];
  $hospital_id = $_SESSION["hospital_id"];
  $get_edit = mysqli_query($conn, "SELECT * FROM vaccines WHERE id = '$eid' AND hospital_id = '$hospital_id'");
  $edit_data = mysqli_fetch_assoc($get_edit);
}

$hospital_id = $_SESSION["hospital_id"];
$select_vaccines = "SELECT * FROM vaccines WHERE hospital_id = '$hospital_id'";
$stock_result = mysqli_query($conn, $select_vaccines);

$total = mysqli_query($conn, $select_vaccines);
$low = mysqli_query($conn, "SELECT * FROM vaccines WHERE hospital_id = '$hospital_id' AND quantity_doses <= 10 AND quantity_doses > 0");
$out = mysqli_query($conn, "SELECT * FROM vaccines WHERE hospital_id = '$hospital_id' AND quantity_doses = 0");
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Vaccine Stock | VaccineCare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

  <div class="d-flex flex-column flex-lg-row">

    <!-- Sidebar -->
    <div class="side">
      <div class="brand">
        <img src="../assets/logo.jpeg" alt="VaccineCare Logo" style="height: 60px; width: auto; border-radius: 8px;">
      </div>
      <div class="role">Hospital Panel</div>
      <a href="dashboard.php"><i class="fa-solid fa-clipboard-list"></i> Dashboard</a>
      <a href="stock.php" class="on"><i class="fa-solid fa-boxes-stacked"></i> Vaccine Stock</a>
      <a href="requests.php"><i class="fa-solid fa-boxes-stacked"></i> Requests</a>

      <div class="gap"></div>
      <div class="help"><b>Every dose counts</b>Keep every child protected and on schedule.</div>
      <a class="out" href="../index.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <!-- Main area -->
    <div class="main flex-grow-1">

      <!-- Top bar -->
      <div class="top">
        <div>
          <h1>Vaccine Stock</h1>
          <small>Monday, 23 November 2026</small>
        </div>
        <div class="d-flex align-items-center gap-3">
          <label class="sbox"><i class="fa-solid fa-magnifying-glass"></i><input placeholder="Search..."></label>
          <span class="bell"><i class="fa-regular fa-bell"></i></span>
          <div class="me d-flex align-items-center gap-2 fw-bold">
            <span class="av">CC</span>
            <div>City Care Hospital<small>Hospital Panel</small></div>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <div class="wrap">

        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="stat">
              <span class="ic "><i class="fa-solid fa-boxes-stacked"></i></span>
              <div><span>Vaccines in stock</span><b><?php echo mysqli_num_rows($total); ?></b></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat">
              <span class="ic c2"><i class="fa-solid fa-triangle-exclamation"></i></span>
              <div><span>Low stock</span><b><?php echo mysqli_num_rows($low); ?></b></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat">
              <span class="ic c3"><i class="fa-solid fa-ban"></i></span>
              <div><span>Unavailable</span><b><?php echo mysqli_num_rows($out); ?></b></div>
            </div>
          </div>
        </div>

        <!-- Add / restock form -->
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">
              <?php
              if ($edit_data) {
                echo "Update vaccine stock";
              } else {
                echo "Add or restock a vaccine";
              }
              ?>
            </h5>
            <form method="post">
              <?php
              if ($edit_data) {
                ?>
                <input type="hidden" name="edit_id" value="<?php echo $edit_data['id']; ?>">
                <?php
              }
              ?>
              <div class="row g-3 mb-3">
                <div class="col-md-4"><label class="form-label">Vaccine</label>
                  <input type="text" class="form-control" name="Vname"
                    value="<?php if ($edit_data) {
                      echo $edit_data['vaccine_name'];
                    } ?>" required>
                </div>
                <div class="col-md-4"><label class="form-label">Quantity (doses)</label><input type="number"
                    class="form-control" placeholder="e.g. 100" name="Vquantity"
                    value="<?php if ($edit_data) {
                      echo $edit_data['quantity_doses'];
                    } ?>" required></div>
                <div class="col-md-4"><label class="form-label">Date received</label><input type="date"
                    class="form-control" name="Vdate"
                    value="<?php if ($edit_data) {
                      echo $edit_data['date_received'];
                    } ?>"></div>
              </div>
              <?php
              if ($edit_data) {
                ?>
                <button type="submit" class="btn btn-primary" name="updatestock">Update stock</button>
                <a href="stock.php" class="btn btn-secondary">Cancel</a>
                <?php
              } else {
                ?>
                <button type="submit" class="btn btn-primary" name="addstock">Add to stock</button>
                <?php
              }
              ?>
            </form>
          </div>
        </div>

        <!-- Stock list -->
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">My vaccine stock</h5>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>Vaccine</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (mysqli_num_rows($stock_result) > 0) {
                    while ($row = mysqli_fetch_assoc($stock_result)) {
                      $qty = $row['quantity_doses'];
                      if ($qty <= 0) {
                        $status_text = "Unavailable";
                        $badge_class = "b-bad";
                      } elseif ($qty <= 10) {
                        $status_text = "Low stock";
                        $badge_class = "b-warn";
                      } else {
                        $status_text = "Available";
                        $badge_class = "b-ok";
                      }
                      ?>
                      <tr>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo $qty; ?></td>
                        <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_text; ?></span></td>
                        <td>
                          <a href="stock.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                          <a href="delete-stock.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this vaccine from your stock?')">Delete</a>
                        </td>
                      </tr>
                      <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="4" class="text-center text-secondary">No vaccine stock found.</td>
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
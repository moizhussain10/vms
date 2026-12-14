<?php
include("../Admin-Includes/header.php");

$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : "";
$to_date   = isset($_GET['to_date']) ? $_GET['to_date'] : "";
$vaccine   = isset($_GET['vaccine']) ? $_GET['vaccine'] : "All vaccines";

$query = "SELECT * FROM bookings WHERE 1=1";

if ($from_date != "") {
  $query .= " AND date >= '$from_date'";
}

if ($to_date != "") {
  $query .= " AND date <= '$to_date'";
}

if ($vaccine != "" && $vaccine != "All vaccines") {
  $query .= " AND vaccine_name = '$vaccine'";
}

$query .= " ORDER BY date DESC, id DESC";
$result = mysqli_query($conn, $query);

$rows = [];
$total_count = 0;
$vaccinated_count = 0;
$not_vaccinated_count = 0;

while ($r = mysqli_fetch_assoc($result)) {
  $rows[] = $r;
  $total_count++;
  if ($r['status'] == 'Approved') {
    $vaccinated_count++;
  } else {
    $not_vaccinated_count++;
  }
}

$vaccines_res = mysqli_query($conn, "SELECT DISTINCT vaccine_name FROM bookings WHERE vaccine_name != ''");
?>

<style>
  @media print {
    .side, .top, .no-print {
      display: none !important;
    }
    .main, .wrap {
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    .card {
      border: 1px solid #ddd !important;
      box-shadow: none !important;
    }
  }
</style>

<!-- Page content -->
<div class="wrap">

  <!-- Filter Card (Hidden on Print) -->
  <div class="card mb-4 no-print">
    <div class="card-body">
      <h5 class="card-title">Child and vaccination report (date wise)</h5>
      <form method="get">
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label">From date</label>
            <input type="date" class="form-control" name="from_date" value="<?php echo $from_date; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">To date</label>
            <input type="date" class="form-control" name="to_date" value="<?php echo $to_date; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Vaccine</label>
            <select class="form-select" name="vaccine">
              <option value="All vaccines" <?php if ($vaccine == "All vaccines") echo "selected"; ?>>All vaccines</option>
              <?php while ($v = mysqli_fetch_assoc($vaccines_res)) {
                $v_name = $v['vaccine_name'];
              ?>
                <option value="<?php echo $v_name; ?>" <?php if ($vaccine == $v_name) echo "selected"; ?>>
                  <?php echo $v_name; ?>
                </option>
              <?php } ?>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Show report</button>
        <a href="reports.php" class="btn btn-outline-secondary">Reset</a>
        <button type="button" class="btn btn-outline-primary" onclick="window.print()">Print Report</button>
      </form>
    </div>
  </div>

  <!-- Printable Report Card -->
  <div class="card mb-4">
    <div class="card-body">

      <!-- Official Report Header -->
      <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
        <div>
          <h4 class="mb-1 fw-bold">VaccineCare Vaccination Report</h4>
          <div class="text-secondary small">
            <strong>Period:</strong>
            <?php echo $from_date != "" ? date("d M Y", strtotime($from_date)) : "Beginning"; ?>
            to
            <?php echo $to_date != "" ? date("d M Y", strtotime($to_date)) : "Today"; ?>
            &nbsp;|&nbsp;
            <strong>Vaccine:</strong> <?php echo $vaccine; ?>
          </div>
        </div>
        <div class="text-end text-secondary small">
          <div><strong>Generated on:</strong> <?php echo date("d M Y"); ?></div>
          <div><strong>Admin Panel</strong></div>
        </div>
      </div>

      <!-- Summary Counters -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="p-3 border rounded bg-light">
            <div class="text-secondary small">Total Records</div>
            <div class="fs-4 fw-bold"><?php echo $total_count; ?></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 border rounded bg-light">
            <div class="text-secondary small">Vaccinated</div>
            <div class="fs-4 fw-bold text-success"><?php echo $vaccinated_count; ?></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 border rounded bg-light">
            <div class="text-secondary small">Not Vaccinated</div>
            <div class="fs-4 fw-bold text-danger"><?php echo $not_vaccinated_count; ?></div>
          </div>
        </div>
      </div>

      <!-- Report Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Child Name</th>
              <th>Parent Name</th>
              <th>Vaccine</th>
              <th>Hospital</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($total_count > 0) {
              $sr = 1;
              foreach ($rows as $row) {
                $is_vaccinated = ($row['status'] == 'Approved');
            ?>
                <tr>
                  <td><?php echo $sr++; ?></td>
                  <td><?php echo date("d M Y", strtotime($row['date'])); ?></td>
                  <td class="fw-semibold"><?php echo $row['child_name']; ?></td>
                  <td><?php echo $row['parent_name']; ?></td>
                  <td><?php echo $row['vaccine_name']; ?></td>
                  <td><?php echo $row['hospital_name']; ?></td>
                  <td>
                    <?php if ($is_vaccinated) { ?>
                      <span class="badge b-ok">Vaccinated</span>
                    <?php } else { ?>
                      <span class="badge b-bad">Not vaccinated</span>
                    <?php } ?>
                  </td>
                </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="7" class="text-center text-secondary py-4">No records found for selected filters.</td>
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
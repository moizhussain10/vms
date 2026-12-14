<?php
include("includes/header.php");

$totalHospitals = 0;
$resHospitals = mysqli_query($conn, "SELECT COUNT(*) AS total FROM hospitals");
if ($resHospitals) {
    $rowH = mysqli_fetch_array($resHospitals);
    $totalHospitals = $rowH["total"];
}

$totalChildren = 0;
$resChildren = mysqli_query($conn, "SELECT COUNT(*) AS total FROM children");
if ($resChildren) {
    $rowC = mysqli_fetch_array($resChildren);
    $totalChildren = $rowC["total"];
}

$totalDoses = 0;
$resDoses = mysqli_query($conn, "SELECT SUM(quantity_doses) AS total FROM vaccines");
if ($resDoses) {
    $rowD = mysqli_fetch_array($resDoses);
    if ($rowD["total"] != null) {
        $totalDoses = $rowD["total"];
    }
}

$totalBookings = 0;
$resBookings = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings");
if ($resBookings) {
    $rowB = mysqli_fetch_array($resBookings);
    $totalBookings = $rowB["total"];
}

$upcomingBookings = 0;
$resUpcoming = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE date >= CURDATE()");
if ($resUpcoming) {
    $rowU = mysqli_fetch_array($resUpcoming);
    $upcomingBookings = $rowU["total"];
}

$filterHospital = "";
if (isset($_GET["hospital_name"])) {
    $filterHospital = $_GET["hospital_name"];
}

$filterVaccine = "";
if (isset($_GET["vaccine_name"])) {
    $filterVaccine = $_GET["vaccine_name"];
}

$sqlHospitals = "SELECT h.id, h.hospital_name, h.address, h.location_link, h.email,
                        SUM(v.quantity_doses) AS available_doses
                 FROM hospitals h
                 LEFT JOIN vaccines v ON v.hospital_id = h.id
                 WHERE h.hospital_name LIKE '%$filterHospital%'
                 AND ('$filterVaccine' = '' OR h.id IN (SELECT hospital_id FROM vaccines WHERE vaccine_name = '$filterVaccine'))
                 GROUP BY h.id
                 ORDER BY h.hospital_name ASC";

$resHospList = mysqli_query($conn, $sqlHospitals);
?>

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="hero-content">
            <div class="trust-badges mb-4" data-aos="fade-right" data-aos-delay="200">
              <div class="badge-item">
                <i class="bi bi-shield-check"></i>
                <span>Child Immunization</span>
              </div>
              <div class="badge-item">
                <i class="bi bi-hospital"></i>
                <span><?php echo $totalHospitals; ?> Partner Hospitals</span>
              </div>
              <div class="badge-item">
                <i class="bi bi-calendar-check"></i>
                <span><?php echo $upcomingBookings; ?> Upcoming Bookings</span>
              </div>
            </div>

            <h1 data-aos="fade-right" data-aos-delay="300">
              Timely <span class="highlight">Vaccination</span> Care for Every Child
            </h1>

            <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
              Register infants and children, check vaccine availability at partner hospitals, book vaccination dates,
              and track immunization records easily.
            </p>

            <div class="hero-stats mb-4" data-aos="fade-right" data-aos-delay="500">
              <div class="stat-item">
                <h3><span data-purecounter-start="0" data-purecounter-end="<?php echo $totalChildren; ?>" data-purecounter-duration="1" class="purecounter"></span></h3>
                <p>Registered Children</p>
              </div>
              <div class="stat-item">
                <h3><span data-purecounter-start="0" data-purecounter-end="<?php echo $totalDoses; ?>" data-purecounter-duration="1" class="purecounter"></span></h3>
                <p>Total Vaccine Doses</p>
              </div>
              <div class="stat-item">
                <h3><span data-purecounter-start="0" data-purecounter-end="<?php echo $totalBookings; ?>" data-purecounter-duration="1" class="purecounter"></span></h3>
                <p>Total Bookings</p>
              </div>
            </div>

            <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
              <a href="book-vaccination.php" class="btn btn-primary">Book Vaccination</a>
              <a href="register.php" class="btn btn-outline">
                <i class="bi bi-person-plus me-2"></i>
                Register Now
              </a>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
            <div class="main-image">
              <img src="assets/img/health/vaccination-3.webp" alt="Child Vaccination" class="img-fluid">
              <div class="floating-card appointment-card">
                <div class="card-icon">
                  <i class="bi bi-shield-plus"></i>
                </div>
                <div class="card-content">
                  <h6>Vaccine Stock</h6>
                  <p><?php echo $totalDoses; ?> Doses</p>
                  <small>Across <?php echo $totalHospitals; ?> Hospitals</small>
                </div>
              </div>
              <div class="floating-card rating-card">
                <div class="card-content">
                  <h6>Bookings</h6>
                  <p><?php echo $totalBookings; ?> Total</p>
                  <small><?php echo $upcomingBookings; ?> Upcoming</small>
                </div>
              </div>
            </div>
            <div class="background-elements">
              <div class="element element-1"></div>
              <div class="element element-2"></div>
              <div class="element element-3"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section><!-- /Hero Section -->

  <!-- About Section -->
  <section id="home-about" class="home-about section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
          <div class="about-content">
            <h2 class="section-heading">E-Vaccination System for Children</h2>
            <p class="lead-text">
              Children can miss important vaccines when records and schedules are handled manually. This system helps
              parents, hospitals, and admins manage vaccinations in one place.
            </p>
            <p>
              Parents can add child details, check vaccination dates, book hospitals, and see completed vaccination
              reports. Hospitals can update vaccine stock and appointment status, while admins manage hospitals,
              bookings, and reports.
            </p>

            <div class="stats-grid">
              <div class="stat-item">
                <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="<?php echo $totalHospitals; ?>" data-purecounter-duration="1"></div>
                <div class="stat-label">Hospitals</div>
              </div>
              <div class="stat-item">
                <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="<?php echo $totalChildren; ?>" data-purecounter-duration="1"></div>
                <div class="stat-label">Children</div>
              </div>
              <div class="stat-item">
                <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="<?php echo $totalBookings; ?>" data-purecounter-duration="1"></div>
                <div class="stat-label">Bookings</div>
              </div>
            </div>

            <div class="cta-section">
              <a href="login.php" class="btn-primary">Login to Portal</a>
            </div>
          </div>
        </div>

        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
          <div class="about-visual">
            <div class="main-image">
              <img src="assets/img/health/facilities-9.webp" alt="Hospital Facility" class="img-fluid">
            </div>
            <div class="floating-card">
              <div class="card-content">
                <div class="icon">
                  <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <div class="card-text">
                  <h4>Three User Roles</h4>
                  <p>Admin, Parent, and Hospital</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section><!-- /About Section -->

  <!-- System Modules Section -->
  <section id="featured-departments" class="featured-departments section">
    <div class="container section-title" data-aos="fade-up">
      <h2>System Modules</h2>
      <p>Features for Admin, Parent, and Hospital users</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row g-5">

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="department-highlight">
            <div class="highlight-icon">
              <i class="bi bi-person-badge"></i>
            </div>
            <h4>Parent Module</h4>
            <p>Register and login to manage child details, check vaccination dates, book hospitals, and view reports.</p>
            <ul class="highlight-list">
              <li>Child Details &amp; Allergies</li>
              <li>Vaccination Dates &amp; Booking</li>
              <li>Vaccination Taken Report</li>
            </ul>
            <a href="register.php" class="highlight-cta">Parent Register</a>
          </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="department-highlight">
            <div class="highlight-icon">
              <i class="bi bi-hospital"></i>
            </div>
            <h4>Hospital Module</h4>
            <p>Register with hospital name, address, and location link, then update vaccine availability and status.</p>
            <ul class="highlight-list">
              <li>Hospital Registration &amp; Login</li>
              <li>Update Vaccine Status</li>
              <li>Manage Appointments</li>
            </ul>
            <a href="login.php" class="highlight-cta">Hospital Login</a>
          </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
          <div class="department-highlight">
            <div class="highlight-icon">
              <i class="bi bi-shield-lock"></i>
            </div>
            <h4>Admin Module</h4>
            <p>View child details, manage hospitals, approve or reject parent requests, and check date-wise reports.</p>
            <ul class="highlight-list">
              <li>Add / Update / Delete Hospital</li>
              <li>Approve or Reject Requests</li>
              <li>Date-Wise Vaccination Reports</li>
            </ul>
            <a href="login.php" class="highlight-cta">Admin Login</a>
          </div>
        </div>

      </div>
    </div>
  </section><!-- /System Modules Section -->

  <!-- Vaccines Section -->
  <section id="featured-services" class="featured-services section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Vaccines List</h2>
      <p>Available vaccine doses across hospitals</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row g-4">
        <?php
        $resVaccines = mysqli_query($conn, "SELECT vaccine_name, SUM(quantity_doses) AS total_doses FROM vaccines GROUP BY vaccine_name ORDER BY vaccine_name ASC");
        if ($resVaccines && mysqli_num_rows($resVaccines) > 0) {
            while ($vacRow = mysqli_fetch_array($resVaccines)) {
                $doses = 0;
                if ($vacRow["total_doses"] != null) {
                    $doses = $vacRow["total_doses"];
                }
        ?>
              <div class="col-lg-3 col-md-6">
                <div class="specialty-card">
                  <div class="specialty-content">
                    <h5><?php echo $vacRow["vaccine_name"]; ?></h5>
                    <span><?php echo $doses; ?> doses available</span>
                  </div>
                </div>
              </div>
        <?php
            }
        } else {
        ?>
          <div class="col-12 text-center">
            <p>No vaccines found in database.</p>
          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section><!-- /Vaccines Section -->

  <!-- Hospitals Search & List Section -->
  <section id="find-a-doctor" class="find-a-doctor section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Hospitals List</h2>
      <p>Search hospitals by name or vaccine</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="200">
        <div class="col-lg-8 text-center">
          <div class="search-section">
            <h3 class="search-title">Search Vaccination Hospital</h3>
            <form class="search-form" action="index.php#find-a-doctor" method="GET">
              <div class="search-input-group">
                <div class="input-wrapper">
                  <i class="bi bi-hospital"></i>
                  <input type="text" class="form-control" name="hospital_name" value="<?php echo $filterHospital; ?>" placeholder="Enter hospital name">
                </div>
                <div class="select-wrapper">
                  <i class="bi bi-shield-check"></i>
                  <select class="form-select" name="vaccine_name">
                    <option value="">All Vaccines</option>
                    <?php
                    $resDropdown = mysqli_query($conn, "SELECT DISTINCT vaccine_name FROM vaccines ORDER BY vaccine_name ASC");
                    if ($resDropdown) {
                        while ($dropRow = mysqli_fetch_array($resDropdown)) {
                            $selected = "";
                            if ($filterVaccine == $dropRow["vaccine_name"]) {
                                $selected = "selected";
                            }
                    ?>
                            <option value="<?php echo $dropRow["vaccine_name"]; ?>" <?php echo $selected; ?>>
                              <?php echo $dropRow["vaccine_name"]; ?>
                            </option>
                    <?php
                        }
                    }
                    ?>
                  </select>
                </div>
                <button type="submit" class="search-btn">
                  <i class="bi bi-search"></i>
                  Search
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="doctors-grid" data-aos="fade-up" data-aos-delay="300">
        <?php
        if ($resHospList && mysqli_num_rows($resHospList) > 0) {
            while ($hospRow = mysqli_fetch_array($resHospList)) {
                $hospDoses = 0;
                if ($hospRow["available_doses"] != null) {
                    $hospDoses = $hospRow["available_doses"];
                }
        ?>
              <div class="doctor-profile" data-aos="zoom-in" data-aos-delay="100">
                <div class="profile-header">
                  <div class="doctor-details">
                    <h4><?php echo $hospRow["hospital_name"]; ?></h4>
                    <span class="specialty-tag"><?php echo $hospDoses; ?> Doses</span>
                    <div class="experience-info mt-2">
                      <i class="bi bi-geo-alt"></i>
                      <span><?php echo $hospRow["address"]; ?></span>
                    </div>
                  </div>
                </div>
                <div class="action-buttons">
                  <?php
                  if ($hospRow["location_link"] != "") {
                  ?>
                    <a href="<?php echo $hospRow["location_link"]; ?>" target="_blank" class="btn-secondary">Location</a>
                  <?php
                  }
                  ?>
                  <a href="book-vaccination.php?hospital_id=<?php echo $hospRow["id"]; ?>" class="btn-primary">Book Now</a>
                </div>
              </div>
        <?php
            }
        } else {
        ?>
          <div class="text-center py-4">
            <p>No hospitals found.</p>
          </div>
        <?php
        }
        ?>
      </div>

    </div>
  </section><!-- /Hospitals Search & List Section -->

</main>

<?php
include("includes/footer.php");
?>
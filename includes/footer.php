<footer id="footer" class="footer-16 footer position-relative">

  <div class="container">

    <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-start">

        <div class="col-lg-6">
          <div class="brand-section">
            <a href="index.php" class="logo d-flex align-items-center mb-4">
              <span class="sitename"><?php echo $brandName; ?></span>
            </a>
            <p class="brand-description">
              Vaccination Management System for tracking child immunizations, vaccine stock, and hospital bookings.
            </p>

            <div class="contact-info mt-5">
              <div class="contact-item">
                <i class="bi bi-geo-alt"></i>
                <span><?php echo $contactAddress; ?></span>
              </div>
              <div class="contact-item">
                <i class="bi bi-envelope"></i>
                <span><?php echo $contactEmail; ?></span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="footer-nav-wrapper">
            <div class="row">

              <div class="col-6 col-lg-4">
                <div class="nav-column">
                  <h6>Pages</h6>
                  <nav class="footer-nav">
                    <a href="index.php">Home</a>
                    <a href="about.php">About</a>
                    <a href="contact.php">Contact</a>
                    <a href="login.php">Book Now</a>
                  </nav>
                </div>
              </div>

              <div class="col-6 col-lg-4">
                <div class="nav-column">
                  <h6>Hospitals</h6>
                  <nav class="footer-nav">
                    <?php
                    $resFootHosp = mysqli_query($conn, "SELECT id, hospital_name FROM hospitals ORDER BY hospital_name ASC LIMIT 5");
                    if ($resFootHosp) {
                        while ($fhRow = mysqli_fetch_array($resFootHosp)) {
                    ?>
                            <a href="login.php"><?php echo $fhRow["hospital_name"]; ?></a>
                    <?php
                        }
                    }
                    ?>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <div class="container">
      <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
        <div class="row align-items-center">

          <div class="col-lg-6">
            <div class="copyright">
              <p>&copy; <?php echo date("Y"); ?> <span class="sitename"><?php echo $brandName; ?></span>. All rights reserved.</p>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="legal-links">
              <a href="login.php">Login</a>
              <a href="contact.php">Contact</a>
              <div class="credits">
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>. Distributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

</footer>

<!-- Scroll Top -->
<a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="assets/js/main.js"></script>

</body>

</html>
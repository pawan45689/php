<!-- footer.php -->
<footer class="bg-dark text-light pt-5 pb-4 mt-5 shadow-lg">
  <div class="container">
    <div class="row">

      <!-- Website Info -->
      <div class="col-md-4 mb-4">
        <h4 class="fw-bold text-uppercase text-warning">🌐 <?= $settings['title'] ?? ''; ?></h4>
        <p class="small text-white"><?= $settings['site_description'] ?? ''; ?></p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-2 mb-4">
        <h5 class="fw-bold text-white mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-decoration-none text-white">Home</a></li>
          <li><a href="about.php" class="text-decoration-none text-white">About</a></li>
          <li><a href="services.php" class="text-decoration-none text-white">Services</a></li>
          <li><a href="contact.php" class="text-decoration-none text-white">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold text-white mb-3">Contact Us</h5>
        <p class="mb-1"><i class="fa fa-envelope me-2"></i> <?= $settings['email1'] ?? ''; ?>, <?= $settings['email2'] ?? ''; ?></p>
        <p class="mb-1"><i class="fa fa-phone me-2"></i> <?= $settings['contact1'] ?? ''; ?>, <?= $settings['contact2'] ?? ''; ?></p>
        <p><i class="fa-solid fa-map-marker-alt me-2"></i> <?= $settings['address'] ?? ''; ?></p>
      </div>

      <!-- Social Media -->
      <div class="col-md-3 mb-4 text-center text-md-start">
        <h5 class="fw-bold mb-3">Follow Us</h5>

        <?php
        // Fetch active social links
        $query = "SELECT * FROM social_media WHERE status=0";
        $result = mysqli_query($con, $query);
        ?>

        <div class="d-flex justify-content-center justify-content-md-start gap-2 flex-wrap">
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <a href="<?= $row['url']; ?>"
               class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center"
               target="_blank"
               title="<?= ucfirst($row['name']); ?>"
               style="width: 38px; height: 38px;">
              <i class="fa-brands fa-<?= strtolower($row['name']); ?> fs-5"></i>
            </a>
          <?php endwhile; ?>
        </div>
      </div>

    </div>

    <!-- Divider -->
    <hr class="bg-secondary">

    <!-- Copyright -->
    <div class="text-center">
      <p class="mb-0 small text-white">
        © <?= date("Y"); ?> <span class="fw-bold text-white"><?= $settings['title'] ?? ''; ?></span> | All Rights Reserved.
      </p>
    </div>
  </div>
</footer>

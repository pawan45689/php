<div class="sticky-top">

  <!-- 🔹 Top Contact + Social Bar -->
  <div class="bg-dark-subtle text-white py-2 small">
    <div class="container">
      <div class="row align-items-center">

        <!-- Left Side (Email + Phone) -->
        <div class="col-md-6 d-flex flex-column flex-md-row align-items-center gap-3 justify-content-center justify-content-md-start">
          <span><i class="fa fa-envelope me-2 text-warning"></i> <?= $settings['email1'] ?? ''; ?></span>
          <span><i class="fa fa-phone me-2 text-warning"></i> <?= $settings['contact1'] ?? ''; ?></span>
        </div>

        <!-- Right Side (Social Icons) -->
        <div class="col-md-6 d-flex align-items-center justify-content-center justify-content-md-end gap-2 mt-2 mt-md-0">
          <span class="fw-bold me-2 d-none d-md-inline">Follow Us:</span>
          <?php
          $query = "SELECT * FROM social_media WHERE status=0";
          $result = mysqli_query($con, $query);
          ?>
          <div class="d-flex gap-2">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <a href="<?= $row['url']; ?>"
                class="btn btn-sm btn-outline-light rounded-circle"
                target="_blank"
                title="<?= ucfirst($row['name']); ?>">
               <i class="fa-brands fa-<?= strtolower($row['name']); ?>"></i>
               
              </a>
            <?php endwhile; ?>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!-- 🔹 Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-uppercase" href="#">
        <?= $settings['title'] ?? 'My Website'; ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-semibold">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about-us.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Our Services</a></li>
          <li class="nav-item"><a class="nav-link" href="contact-us.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>
</div>
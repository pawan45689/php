<?php
$pageTitle = "Home";
include "includes/header.php";
?>

<!-- Hero Section -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/images/slider1.jpg" class="d-block w-100" alt="..." style="height: 600px; object-fit: cover;">
    </div>
    <div class="carousel-item">
      <img src="assets/images/slider2.jpg" class="d-block w-100" alt="..." style="height: 600px; object-fit: cover;">
    </div>
    <div class="carousel-item">
      <img src="assets/images/slider3.jpg" class="d-block w-100" alt="..." style="height: 600px; object-fit: cover;">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Intro Section -->
<section class="py-5 text-center">
  <div class="container">
    <h2 class="fw-bold text-primary"><?php echo $settings['title']; ?></h2>
    <p class="text-muted mx-auto mb-4" style="max-width: 800px;">
      We are a dedicated team offering high-quality services and solutions
      to help businesses achieve their goals. Our expertise and experience
      make us the perfect partner for your success.
    </p>
    <a href="about.php" class="btn btn-outline-primary btn-lg">Learn More</a>
  </div>
</section>

<!-- About Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="assets/images/about.png" class="img-fluid rounded-4 shadow" alt="About Us">
      </div>
      <div class="col-md-6">
        <h2 class="fw-bold">About Us</h2>
        <p class="text-muted">
          We are a passionate team committed to delivering excellence. From strategy
          to execution, we provide tailored solutions that bring measurable results
          for our clients.
        </p>
        <a href="about.php" class="btn btn-primary">Discover More</a>
      </div>
    </div>
  </div>
</section>

<!-- Services Section -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">🌐 Our Services</h2>
    <div class="row g-4">
      <?php $result = mysqli_query($con, "SELECT * FROM services WHERE status = 0 ORDER BY id DESC"); ?>
      <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <div class="col-md-4 col-sm-6">
            <div class="card h-100 shadow-lg border-0 service-card">
              <!-- Service Image -->
              <?php if(!empty($row['image']) && file_exists("assets/uploads/services/".$row['image'])): ?>
                <img src="assets/uploads/services/<?= $row['image'];?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']); ?>" style="height:200px; object-fit:cover;">
              <?php else: ?>
                <img src="assets/no-image.png" class="card-img-top" alt="No image" style="height:200px; object-fit:cover;">
              <?php endif; ?>

              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold text-primary"><?= htmlspecialchars($row['name']); ?></h5>
                <p class="card-text text-muted mb-4"><?= htmlspecialchars(substr($row['small_description'], 0, 100)); ?>...</p>
                <div class="mt-auto">
                  <a href="service-details.php?slug=<?= $row['slug']; ?>" class="btn btn-outline-primary btn-sm w-100">Read More</a>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="text-center text-muted fw-bold">No services available at the moment.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center bg-primary text-white">
  <div class="container">
    <h2 class="fw-bold">🚀 Ready to work with us?</h2>
    <p class="mb-4">Get in touch today and let’s start building something amazing together.</p>
    <a href="contact.php" class="btn btn-light btn-lg">Contact Us</a>
  </div>
</section>

<style>
  .service-card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
  }
</style>

<?php include "includes/footer.php"; ?>

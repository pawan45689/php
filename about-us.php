<?php
$pageTitle = "About Us";
include "includes/header.php"; ?>

<div class="py-5 bg-secondary mt-5">
    <div class="container">
        <h1 class="fw-bold text-white text-center ">About Us</h1>
    </div>
</div>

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
<?php include "includes/footer.php"; ?>
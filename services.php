<style>.card-img-top {
    width: 100%;      
    height: 300px;
    object-fit: cover; 
}</style>
<?php
$pageTitle = "Services";
include "includes/header.php";

// Fetch all active services
$result = mysqli_query($con, "SELECT * FROM services WHERE status = 0 ORDER BY id DESC");
?>


<div class="py-5 bg-secondary mt-5">
    <div class="container">
        <h1 class="fw-bold text-white text-center ">🌐 Our Services</h1>
    </div>
</div>
<div class="container my-5">
    <h2 class="text-center mb-4 fw-bold">🌐 Our Services</h2>
    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card shadow-lg border-0 h-100 d-flex flex-column">
                        <!-- Service Image -->
                        <?php if(!empty($row['image']) && file_exists("assets/uploads/services/".$row['image'])): ?>
                            <img src="assets/uploads/services/<?= $row['image']; ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']); ?>">
                        <?php else: ?>
                            <img src="assets/no-image.png" class="card-img-top" alt="No image">
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <!-- Service Title -->
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($row['name']); ?></h5>
                            <!-- Short Description -->
                            <p class="card-text text-muted mb-4">
                                <?= htmlspecialchars(substr($row['small_description'], 0, 100)); ?>...
                            </p>
                            <!-- Read More Button at bottom -->
                            <div class="mt-auto">
                                <a href="service-details.php?slug=<?= $row['slug']; ?>" class="btn btn-primary btn-sm w-100">Read More</a>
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

<?php include "includes/footer.php"; ?>

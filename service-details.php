<?php
$pageTitle = "Service Details";
include "includes/header.php";

if (isset($_GET['slug']) && !empty($_GET['slug'])) {
    $slug = mysqli_real_escape_string($con, $_GET['slug']);
    $query = "SELECT * FROM services WHERE slug = '$slug' AND status = 0 LIMIT 1";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $service = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='container my-5'><p class='text-center text-danger fw-bold'>Service not found.</p></div>";
        include "includes/footer.php";
        exit;
    }
} else {
    echo "<div class='container my-5'><p class='text-center text-danger fw-bold'>Invalid service.</p></div>";
    include "includes/footer.php";
    exit;
}
?>

<div class="container my-5">
    <div class="row g-5">
        <!-- Left Section -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <?php if (!empty($service['image']) && file_exists("assets/uploads/services/" . $service['image'])): ?>
                    <img src="assets/uploads/services/<?= $service['image']; ?>" 
                         class="img-fluid w-100" 
                         style="max-height: 350px; object-fit: cover;" 
                         alt="<?= htmlspecialchars($service['name']); ?>">
                <?php else: ?>
                    <img src="assets/no-image.png"  style="height: 450px; object-fit: cover;" alt="No image">
                <?php endif; ?>

                <div class="p-4">
                    <h2 class="fw-bold mb-3 text-primary"><?= htmlspecialchars($service['name']); ?></h2>
                    <p class="text-muted mb-3"><strong>Brief Overview:</strong> <?= htmlspecialchars($service['small_description']); ?></p>
                    <p class="mb-4"><strong>Detailed Description:</strong><br><?= nl2br(htmlspecialchars($service['long_description'])); ?></p>
                </div>

                <!-- SEO Meta Info -->
                <div class="bg-light border-top px-4 py-3">
                    <h5 class="fw-bold text-dark mb-3">📊 SEO & Meta Information</h5>
                    <ul class="list-unstyled small">
                        <li><strong>Page Title:</strong> <?= htmlspecialchars($service['meta_title']); ?></li>
                        <li><strong>Meta Description:</strong> <?= htmlspecialchars($service['meta_description']); ?></li>
                        <li><strong>Keywords:</strong> <?= htmlspecialchars($service['meta_keywords']); ?></li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary btn-sm mt-2">← Back to Services</a>
                </div>
            </div>
        </div>

        <!-- Right Section (Enquiry Form) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 120px; z-index: 999;">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-primary mb-4">📩 Enquire About This Service</h4>
                    <form action="code.php" method="POST">
                        <input type="hidden" name="service" value="<?= htmlspecialchars($service['name']); ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Name</label>
                            <input type="text" name="name" class="form-control rounded-3" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Email</label>
                            <input type="email" name="email" class="form-control rounded-3" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Phone</label>
                            <input type="text" name="phone" class="form-control rounded-3" required>
                        </div>
                         <div class="mb-3">
                            <label class="form-label fw-semibold">Service</label>
                            <input type="text" name="service" readonly value="<?= htmlspecialchars($service['name']); ?>" class="form-control rounded-3" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Message</label>
                            <textarea name="message" class="form-control rounded-3" rows="4" required></textarea>
                        </div>

                        <button type="submit" name="sendenquiry" class="btn btn-primary w-100 rounded-3">Send Enquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<?php include 'include/header.php';

if (!isset($_GET['id'])) {
    header('Location: services.php');
    exit();
}

$id = (int)$_GET['id'];

// Fetch service data
$query = mysqli_query($con, "SELECT * FROM services WHERE id = $id");
if (mysqli_num_rows($query) == 0) {
    $_SESSION['msg'] = "Service not found!";
    header('Location: services.php');
    exit();
}
$service = mysqli_fetch_assoc($query);
?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-10 col-md-12">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">✏ Edit Service</h4>
                <a href="services.php" class="btn btn-light btn-sm">⬅ Back</a>
            </div>

            <div class="card-body p-4">
                <form action="service-store.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $service['id']; ?>">

                    <div class="row g-3">

                        <!-- Service Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Service Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Service Name"
                                value="<?= htmlspecialchars($service['name']); ?>" required>
                        </div>

                        <!-- Small Description -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Short Description</label>
                            <input type="text" name="small_description" class="form-control "
                                value="<?= htmlspecialchars($service['small_description']); ?>" required>
                        </div>

                        <!-- Long Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Long Description</label>
                            <textarea name="long_description" rows="5" class="form-control mySummernote"
                                required><?= htmlspecialchars($service['long_description']); ?></textarea>
                        </div>

                        <!-- Service Image -->
                        <!-- Service Image -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Service Image</label>
                            <?php if ($service['image']): ?>
                                <div class="mb-2">
                                    <img src="../assets/uploads/services/<?= $service['image']; ?>" alt="Service Image"
                                        width="100" height="100" class="img-thumbnail">
                                </div>
                                <!-- hidden input for old image -->
                                <input type="hidden" name="old_image" value="<?= $service['image']; ?>">
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Upload a new image to replace existing one</small>
                        </div>


                        <!-- Status -->
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="status" class="form-check-input" id="statusCheck" <?= $service['status'] ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="statusCheck">Status</label>
                            </div>
                        </div>

                        <!-- SEO Section -->
                        <div class="col-md-12 mt-3">
                            <h5 class="fw-bold text-primary border-bottom pb-2">🔍 SEO Settings</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control"
                                value="<?= htmlspecialchars($service['meta_title']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control"><?= htmlspecialchars($service['meta_description']); ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control"
                                value="<?= htmlspecialchars($service['meta_keywords']); ?>">
                        </div>

                        <!-- Submit -->
                        <div class="col-md-12 text-end mt-3">
                            <button type="submit" name="updateservice" class="btn btn-success btn-lg">
                                💾 Update Service
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
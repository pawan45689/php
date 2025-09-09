<?php include 'include/header.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $result = mysqli_query($con, "SELECT * FROM social_media WHERE id = $id");
    if (mysqli_num_rows($result) > 0) {
        $social = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='alert alert-danger'>Social Media not found!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-danger'>No Social ID provided!</div>";
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">✏️ Edit Social Media Link</h4>
                <a href="social-media.php" class="btn btn-light btn-sm">⬅ Back</a>
            </div>

            <div class="card-body p-4">
                <form action="code.php" method="POST" autocomplete="off">
                    <!-- Hidden ID -->
                    <input type="hidden" name="social_id" value="<?= $social['id']; ?>">

                    <div class="row g-3">
                        <!-- Platform Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Platform Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter platform name" value="<?= htmlspecialchars($social['name']); ?>" required>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="status" class="form-check-input" id="statusCheck"
                                    <?= ($social['status'] == 1) ? 'checked' : ''; ?>>

                                <label class="form-check-label fw-bold" for="statusCheck">Status</label>
                            </div>
                        </div>

                        <!-- URL -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">URL</label>
                            <input type="url" name="url" class="form-control" placeholder="Enter social link URL" value="<?= htmlspecialchars($social['url']); ?>" required>
                        </div>

                        <!-- Save Button -->
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" name="updatesocial" class="btn btn-success btn-lg">
                                💾 Save Social Link
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>